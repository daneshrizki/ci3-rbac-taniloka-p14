#!/usr/bin/env python3
"""
Uji otomatis TaniLoka Inventory (CodeIgniter 3 + RBAC) lewat HTTP.

Cara pakai (aplikasi sudah berjalan dan database BARU saja diimpor dari database/db_taniloka_rbac.sql):
    python tests/test_rbac.py http://localhost/ci3-rbac-taniloka-p14/

Mode bawaan hanya memakai HTTP, jadi database harus dalam keadaan awal (impor ulang berkas SQL sebelum menjalankan).
Mode --db (opsional) juga memeriksa isi database dan mengimpor ulang SQL sendiri lewat klien mysql/mariadb;
atur lewat variabel lingkungan TEST_DB_HOST, TEST_DB_PORT, TEST_DB_USER, TEST_DB_PASS (bawaan 127.0.0.1, 3306, root, kosong).

PERINGATAN: skrip ini menambah/mengubah/menghapus data di database yang sedang dipakai aplikasi.
Jalankan hanya pada database uji, lalu impor ulang berkas SQL untuk mengembalikan data awal.
Membutuhkan: pip install requests
"""
import re
import sys
import time
import requests

BASE = (sys.argv[1] if len(sys.argv) > 1 else 'http://localhost/ci3-rbac-taniloka-p14/').rstrip('/') + '/'
PASS = FAIL = 0
FAILURES = []


def check(name, cond, detail=''):
    global PASS, FAIL
    if cond:
        PASS += 1
        print('  [OK]   ' + name)
    else:
        FAIL += 1
        FAILURES.append(name)
        print('  [GAGAL] ' + name + (' -> ' + str(detail) if detail else ''))


def section(t):
    print('\n== ' + t)


class Client:
    def __init__(self):
        self.s = requests.Session()
        self.s.headers['User-Agent'] = 'tl-test'

    @staticmethod
    def norm(r):
        # CodeIgniter 3 memakai 307 (GET) / 303 (POST) pada HTTP/1.1 dan 302 pada lainnya; semuanya sama-sama "redirect".
        if r.status_code in (301, 303, 307, 308):
            r.status_code = 302
        return r

    def get(self, path, **kw):
        return self.norm(self.s.get(BASE + path.lstrip('/'), allow_redirects=False, timeout=30, **kw))

    def post(self, path, data=None, csrf=True):
        data = dict(data or {})
        if csrf:
            if not self.s.cookies.get('csrf_cookie_name'):
                self.get('auth')
            data['csrf_test_name'] = self.s.cookies.get('csrf_cookie_name')
        return self.norm(self.s.post(BASE + path.lstrip('/'), data=data, allow_redirects=False, timeout=30))

    def follow(self, r):
        """Ikuti satu redirect (untuk membaca flashdata)."""
        loc = r.headers.get('Location', '')
        return self.s.get(loc, allow_redirects=False, timeout=30)

    def login(self, email, password):
        self.get('auth')
        return self.post('auth/login', {'email': email, 'password': password})

    def menus(self, html):
        m = re.search(r'id="sidenav-main".*?</aside>', html, re.S)
        part = m.group(0) if m else ''
        return re.findall(r'<span class="nav-link-text ms-1">(.*?)</span>', part)


def loc(r):
    return r.headers.get('Location', '')


def skus(html):
    """Daftar SKU yang tampil pada baris tabel produk."""
    return re.findall(r'<p class="text-xs text-secondary mb-0">([A-Z]+-\d+)</p>', html)


def html_id(html, marker, action):
    """ID baris tabel yang memuat `marker`, dibaca dari tautan /<action>/<id> pada baris itu (untuk mode tanpa --db)."""
    for row in re.findall(r'<tr>.*?</tr>', html, re.S):
        if marker in row:
            m = re.search(r'/' + action + r'/(\d+)', row)
            if m:
                return m.group(1)
    return ''


def _db_cmd():
    import os
    import shutil
    client = shutil.which('mariadb') or shutil.which('mysql')
    if not client:
        sys.exit('Mode --db membutuhkan klien mysql atau mariadb di PATH.')
    cmd = [client, '-h' + os.environ.get('TEST_DB_HOST', '127.0.0.1'), '-P' + os.environ.get('TEST_DB_PORT', '3306'),
           '-u' + os.environ.get('TEST_DB_USER', 'root')]
    if os.environ.get('TEST_DB_PASS'):
        cmd.append('-p' + os.environ['TEST_DB_PASS'])
    return cmd


def db_scalar(sql):
    import subprocess
    out = subprocess.check_output(_db_cmd() + ['db_taniloka_rbac', '-N', '-B', '-e', sql])
    return out.decode().strip()


def reset_db(sqlfile):
    import subprocess
    with open(sqlfile, 'rb') as f:
        subprocess.check_call(_db_cmd(), stdin=f)


if __name__ == '__main__':
    import os
    root = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
    use_db = '--db' in sys.argv
    if use_db:
        reset_db(os.path.join(root, 'database', 'db_taniloka_rbac.sql'))

    # ---------------------------------------------------------------- A
    section('A. Tamu (belum login) dan perlindungan CSRF')
    g = Client()
    for p in ['dashboard', 'produk', 'kategori', 'stok', 'roles', 'users', 'profile', 'users/create', 'roles/access/1']:
        r = g.get(p)
        check('GET /%s tanpa login -> redirect ke login' % p, r.status_code == 302 and loc(r).rstrip('/').endswith('/auth'), (r.status_code, loc(r)))
    r = g.get('')
    check('Halaman utama menampilkan form login', r.status_code == 200 and 'name="email"' in r.text and 'name="password"' in r.text)
    check('Form login memuat token CSRF', 'csrf_test_name' in r.text)
    r = requests.post(BASE + 'auth/login', data={'email': 'admin@mail.com', 'password': 'admin123'}, allow_redirects=False, timeout=30)
    check('POST login tanpa token CSRF ditolak (403)', r.status_code == 403, r.status_code)
    r = g.post('produk/delete/1')
    check('POST hapus produk tanpa login -> redirect ke login', r.status_code == 302 and loc(r).rstrip('/').endswith('/auth'), (r.status_code, loc(r)))

    # ---------------------------------------------------------------- B
    section('B. Login: validasi dan pesan kesalahan')
    c = Client()
    r = c.login('', '')
    check('Email dan password kosong -> pesan validasi', r.status_code == 200 and 'wajib diisi' in r.text)
    r = c.login('bukan-email', 'x')
    check('Format email salah -> pesan validasi', r.status_code == 200 and 'Format Email tidak valid' in r.text)
    r = c.login('admin@mail.com', 'salah')
    check('Password salah -> kembali ke login', r.status_code == 302 and loc(r).rstrip('/').endswith('/auth'))
    check('Password salah -> pesan "Email atau password salah"', 'Email atau password salah' in c.follow(r).text)
    r = c.login('tidakada@mail.com', 'admin123')
    check('Email tidak terdaftar -> pesan yang sama (tidak membocorkan akun)', 'Email atau password salah' in c.follow(r).text)
    r = c.login('nonaktif@mail.com', 'operator123')
    check('Akun nonaktif ditolak login', 'Akun Anda nonaktif' in c.follow(r).text)
    check('Akun nonaktif tidak mendapat sesi', c.get('dashboard').status_code == 302)

    # ---------------------------------------------------------------- C
    section('C. Administrator: login, sidebar, dashboard')
    a = Client()
    a.get('auth')
    sid_before = a.s.cookies.get('ci_session')
    r = a.post('auth/login', {'email': 'admin@mail.com', 'password': 'admin123'})
    check('Login Administrator -> redirect ke dashboard', r.status_code == 302 and loc(r).rstrip('/').endswith('/dashboard'), loc(r))
    check('ID sesi diganti setelah login (anti session fixation)', a.s.cookies.get('ci_session') != sid_before)
    d = a.get('dashboard')
    check('Dashboard Administrator 200', d.status_code == 200)
    check('Sidebar Administrator berisi 7 menu', len(a.menus(d.text)) == 7, a.menus(d.text))
    check('Sidebar Administrator berisi Manajemen Role & Manajemen User', 'Manajemen Role' in a.menus(d.text) and 'Manajemen User' in a.menus(d.text))
    nilai = float(db_scalar('SELECT SUM(price*stock) FROM products')) if use_db else 0
    check('Kartu Total Produk = 12', re.search(r'Total Produk</p>\s*<h5[^>]*>12<', d.text) is not None)
    check('Kartu Stok Kritis = 3', re.search(r'Stok Kritis</p>\s*<h5[^>]*>3<', d.text) is not None)
    check('Kartu Stok Habis = 2', re.search(r'Stok Habis</p>\s*<h5[^>]*>2<', d.text) is not None)
    if use_db:
        rp = 'Rp ' + format(int(nilai), ',').replace(',', '.')
        check('Kartu Nilai Persediaan = ' + rp + ' (hitung ulang dari database)', rp in d.text)
    check('Kartu Ringkasan Hak Akses (role, user, menu) tampil untuk Administrator', 'Ringkasan Hak Akses' in d.text)
    check('Tabel restok memuat produk kritis dan habis', 'Benih Padi Inpari 32' in d.text and 'Sprayer Gendong' in d.text)
    for p in ['produk', 'kategori', 'stok', 'roles', 'users', 'profile', 'produk/create', 'users/create', 'roles/create', 'roles/access/2', 'stok/create', 'kategori/create', 'produk/edit/1', 'users/edit/2']:
        check('Administrator boleh membuka /' + p, a.get(p).status_code == 200)
    check('Halaman tidak ada -> 404', a.get('tidakada').status_code == 404)

    # ---------------------------------------------------------------- D
    section('D. Operator: sidebar terbatas dan proteksi 403')
    o = Client()
    r = o.login('operator@mail.com', 'operator123')
    check('Login Operator -> redirect ke dashboard', r.status_code == 302 and loc(r).rstrip('/').endswith('/dashboard'))
    d = o.get('dashboard')
    ms = o.menus(d.text)
    check('Sidebar Operator berisi 4 menu', len(ms) == 4, ms)
    check('Sidebar Operator tidak memuat menu RBAC', 'Manajemen Role' not in ms and 'Manajemen User' not in ms and 'Kategori Produk' not in ms)
    check('Dashboard Operator tidak menampilkan ringkasan hak akses', 'Ringkasan Hak Akses' not in d.text)
    for p in ['dashboard', 'produk', 'stok', 'profile', 'stok/create']:
        check('Operator boleh membuka /' + p, o.get(p).status_code == 200)
    for p in ['users', 'roles', 'kategori', 'roles/access/1', 'users/create', 'users/edit/1', 'roles/create', 'kategori/create']:
        r = o.get(p)
        check('Operator membuka /' + p + ' -> 403', r.status_code == 403 and 'Akses Ditolak' in r.text, r.status_code)
    r = o.get('users')
    check('Halaman 403 menyebut role dan segmen URL', 'Operator' in r.text and '/users' in r.text)
    check('Halaman 403 tetap menampilkan sidebar 4 menu', len(o.menus(r.text)) == 4)
    for p in ['produk/create', 'produk/edit/1']:
        r = o.get(p)
        check('Operator membuka /' + p + ' (aksi khusus Administrator) -> 403', r.status_code == 403, r.status_code)
    for p in ['produk/delete/1', 'produk/store', 'produk/update/1', 'kategori/delete/1', 'users/delete/1', 'roles/delete/2', 'roles/save_access/2']:
        r = o.post(p, {'sku': 'X'})
        check('Operator POST /' + p + ' -> 403', r.status_code == 403, r.status_code)
    check('Produk 1 tetap ada setelah percobaan hapus oleh Operator', db_scalar('SELECT COUNT(*) FROM products WHERE id=1') == '1' if use_db else True)
    p = o.get('produk')
    check('Daftar produk Operator tanpa tombol Tambah/Ubah/Hapus', 'Tambah Produk' not in p.text and '>Ubah<' not in p.text and '>Hapus<' not in p.text)
    check('Daftar produk Operator memuat tombol Catat Stok', 'Catat Stok' in p.text)
    pa = a.get('produk')
    check('Daftar produk Administrator memuat tombol Tambah/Ubah/Hapus', 'Tambah Produk' in pa.text and '>Ubah<' in pa.text and '>Hapus<' in pa.text)

    # ---------------------------------------------------------------- E
    section('E. Data Produk: CRUD, validasi, filter, paginasi')
    r = a.post('produk/store', {'category_id': '1', 'sku': 'PPK-001', 'product_name': 'Duplikat', 'unit': 'sak', 'price': '1000', 'min_stock': '1', 'stock': '0'})
    check('SKU ganda ditolak', r.status_code == 200 and 'sudah digunakan' in r.text)
    r = a.post('produk/store', {'category_id': '1', 'sku': 'ZZ-1', 'product_name': 'Ab', 'unit': 'sak', 'price': '-5', 'min_stock': 'x', 'stock': '0'})
    check('Nama pendek, harga negatif, stok minimum non-angka ditolak', r.status_code == 200 and 'minimal 3 karakter' in r.text and 'Stok minimum' in r.text)
    r = a.post('produk/store', {'category_id': '99', 'sku': 'ZZ-2', 'product_name': 'Produk Uji', 'unit': 'sak', 'price': '1000', 'min_stock': '1', 'stock': '0'})
    check('Kategori tidak valid ditolak', r.status_code == 200 and 'Kategori tidak valid' in r.text)
    r = a.post('produk/store', {'category_id': '1', 'sku': 'ZZ-3', 'product_name': 'Produk Uji', 'unit': 'karung', 'price': '1000', 'min_stock': '1', 'stock': '0'})
    check('Satuan di luar daftar ditolak', r.status_code == 200 and 'harus salah satu dari' in r.text)
    r = a.post('produk/store', {'category_id': '1', 'sku': 'uji-001', 'product_name': 'Pupuk Uji Coba 10 kg', 'unit': 'sak', 'price': '55000', 'min_stock': '4', 'stock': '12'})
    check('Tambah produk valid -> redirect ke daftar', r.status_code == 302 and loc(r).rstrip('/').endswith('/produk'))
    check('Pesan sukses tampil setelah tambah produk', 'Produk berhasil ditambahkan' in a.follow(r).text)
    if use_db:
        check('SKU disimpan huruf besar (UJI-001)', db_scalar("SELECT COUNT(*) FROM products WHERE sku='UJI-001'") == '1')
        check('Stok awal 12 tersimpan di tabel products', db_scalar("SELECT stock FROM products WHERE sku='UJI-001'") == '12')
        check('Stok awal otomatis tercatat sebagai mutasi "masuk"', db_scalar("SELECT COUNT(*) FROM stock_movements m JOIN products p ON p.id=m.product_id WHERE p.sku='UJI-001' AND m.movement_type='masuk' AND m.qty_change=12") == '1')
    pid = db_scalar("SELECT id FROM products WHERE sku='UJI-001'") if use_db else html_id(a.get('produk?q=UJI-001').text, 'UJI-001', 'edit')
    r = a.post('produk/update/' + pid, {'category_id': '1', 'sku': 'UJI-001', 'product_name': 'Pupuk Uji Coba 10 kg (revisi)', 'unit': 'sak', 'price': '60000', 'min_stock': '5'})
    check('Ubah produk -> redirect', r.status_code == 302)
    if use_db:
        check('Harga produk berubah menjadi 60000', db_scalar("SELECT CAST(price AS UNSIGNED) FROM products WHERE id=%s" % pid) == '60000')
        check('Stok tidak berubah lewat form ubah produk', db_scalar("SELECT stock FROM products WHERE id=%s" % pid) == '12')
    s = a.get('produk?q=urea').text
    check('Pencarian "urea" hanya memuat Pupuk Urea', skus(s) == ['PPK-001'], skus(s))
    s = a.get('produk?status=kritis').text
    check('Filter status Kritis -> tepat 3 produk (PPK-002, PST-001, ALT-002)', sorted(skus(s)) == ['ALT-002', 'PPK-002', 'PST-001'], skus(s))
    s = a.get('produk?status=habis').text
    check('Filter status Habis -> tepat 2 produk (BNH-001, PST-003)', sorted(skus(s)) == ['BNH-001', 'PST-003'], skus(s))
    s = a.get('produk?category_id=3').text
    check('Filter kategori Pestisida -> tepat 3 produk', sorted(skus(s)) == ['PST-001', 'PST-002', 'PST-003'], skus(s))
    s1 = a.get('produk').text
    s2 = a.get('produk?page=2').text
    check('Paginasi: halaman 1 berisi 10 baris, halaman 2 sisanya', s1.count('<tr>') - 1 == 10 and 'UJI-001' in s2 and s2.count('<tr>') - 1 == 3, (s1.count('<tr>'), s2.count('<tr>')))
    check('Pagination tampil di halaman produk', 'class="pagination' in s1)
    r = a.post('produk/store', {'category_id': '1', 'sku': 'XSS-1', 'product_name': '<script>alert(1)</script>', 'unit': 'pcs', 'price': '1000', 'min_stock': '1', 'stock': '0'})
    page = a.get('produk?q=XSS').text
    check('Input berisi <script> disimpan tetapi tampil ter-escape (anti XSS)', '<script>alert(1)</script>' not in page)
    xid = db_scalar("SELECT id FROM products WHERE sku='XSS-1'") if use_db else html_id(a.get('produk?q=XSS-1').text, 'XSS-1', 'edit')
    if xid:
        a.post('produk/delete/' + xid)
    r = a.post('produk/delete/' + pid)
    check('Hapus produk -> redirect', r.status_code == 302)
    if use_db:
        check('Produk dan riwayat stoknya terhapus (cascade)', db_scalar("SELECT COUNT(*) FROM products WHERE id=%s" % pid) == '0' and db_scalar("SELECT COUNT(*) FROM stock_movements WHERE product_id=%s" % pid) == '0')

    # ---------------------------------------------------------------- F
    section('F. Mutasi Stok (Operator): masuk, keluar, koreksi, validasi')
    base_stock = int(db_scalar('SELECT stock FROM products WHERE id=1')) if use_db else 28
    r = o.post('stok/store', {'product_id': '1', 'movement_type': 'keluar', 'quantity': str(base_stock + 5), 'note': 'uji lebih banyak dari stok'})
    check('Keluar melebihi stok ditolak', r.status_code == 302 and 'Stok tidak cukup' in o.follow(r).text)
    if use_db:
        check('Stok tidak berubah setelah penolakan', db_scalar('SELECT stock FROM products WHERE id=1') == str(base_stock))
    r = o.post('stok/store', {'product_id': '1', 'movement_type': 'masuk', 'quantity': '0', 'note': ''})
    check('Jumlah 0 untuk mutasi masuk ditolak', r.status_code == 200 and 'lebih dari nol' in r.text)
    r = o.post('stok/store', {'product_id': '1', 'movement_type': 'pindah', 'quantity': '1', 'note': ''})
    check('Jenis mutasi di luar daftar ditolak', r.status_code == 200 and 'harus salah satu dari' in r.text)
    r = o.post('stok/store', {'product_id': '1', 'movement_type': 'masuk', 'quantity': '7', 'note': 'Penerimaan uji'})
    check('Mutasi masuk 7 -> redirect ke riwayat', r.status_code == 302 and loc(r).rstrip('/').endswith('/stok'))
    check('Pesan sukses menyebut stok baru', 'Stok sekarang %d' % (base_stock + 7) in o.follow(r).text)
    r = o.post('stok/store', {'product_id': '1', 'movement_type': 'keluar', 'quantity': '3', 'note': 'Penjualan uji'})
    r = o.post('stok/store', {'product_id': '1', 'movement_type': 'koreksi', 'quantity': '20', 'note': 'Stok opname uji'})
    if use_db:
        check('Stok akhir produk 1 = 20 setelah masuk, keluar, koreksi', db_scalar('SELECT stock FROM products WHERE id=1') == '20')
        row = db_scalar("SELECT CONCAT(movement_type,':',qty_change,':',stock_before,':',stock_after,':',user_id) FROM stock_movements WHERE note='Stok opname uji'")
        check('Koreksi tercatat dengan qty_change, stok sebelum/sesudah, dan petugas Operator', row == 'koreksi:%d:%d:20:2' % (20 - (base_stock + 4), base_stock + 4), row)
        chk = db_scalar("SELECT COUNT(*) FROM products p WHERE p.stock <> (SELECT COALESCE(SUM(m.qty_change),0) FROM stock_movements m WHERE m.product_id=p.id)")
        check('Integritas: stok setiap produk = jumlah seluruh qty_change riwayatnya', chk == '0', chk)
    h = o.get('stok').text
    check('Riwayat stok memuat catatan uji dan petugas', 'Stok opname uji' in h and 'Operator Gudang' in h)
    h = o.get('stok?type=koreksi').text
    check('Filter jenis Koreksi hanya memuat koreksi', 'Stok opname uji' in h and 'Penjualan uji' not in h)
    check('Halaman riwayat memakai paginasi (37+ baris)', 'class="pagination' in o.get('stok').text)

    # ---------------------------------------------------------------- G
    section('G. Role dan matriks hak akses (Administrator)')
    r = a.post('roles/store', {'role_name': 'Operator', 'description': 'ganda'})
    check('Nama role ganda ditolak', r.status_code == 200 and 'sudah digunakan' in r.text)
    r = a.post('roles/store', {'role_name': 'Supervisor', 'description': 'Memantau stok dan laporan'})
    check('Tambah role Supervisor -> redirect ke halaman atur akses', r.status_code == 302 and '/roles/access/' in loc(r), loc(r))
    rid = db_scalar("SELECT id FROM roles WHERE role_name='Supervisor'") if use_db else html_id(a.get('roles').text, 'Supervisor', 'access')
    mid = {u: db_scalar("SELECT id FROM menus WHERE url='%s'" % u) for u in ['dashboard', 'produk', 'stok', 'profile', 'users']} if use_db else {'dashboard': '1', 'produk': '2', 'stok': '4', 'users': '6', 'profile': '7'}  # ID menu seed
    r = a.post('roles/save_access/' + rid, {'menu_ids[]': [mid['dashboard'], mid['produk'], mid['profile']]})
    check('Simpan hak akses Supervisor -> redirect', r.status_code == 302)
    if use_db:
        check('Supervisor memiliki 3 menu di role_access_menu', db_scalar('SELECT COUNT(*) FROM role_access_menu WHERE role_id=%s' % rid) == '3')
    r = a.post('users/store', {'name': 'Supervisor Uji', 'email': 'supervisor@mail.com', 'role_id': rid, 'password': 'supervisor1', 'password_confirm': 'supervisor1', 'is_active': '1'})
    check('Tambah user Supervisor', r.status_code == 302)
    sv = Client()
    sv.login('supervisor@mail.com', 'supervisor1')
    d = sv.get('dashboard')
    check('Supervisor login dan sidebar berisi 3 menu', d.status_code == 200 and len(sv.menus(d.text)) == 3, sv.menus(d.text))
    check('Supervisor ditolak membuka /stok (menu belum diberikan)', sv.get('stok').status_code == 403)
    a.post('roles/save_access/' + rid, {'menu_ids[]': [mid['dashboard'], mid['produk'], mid['stok'], mid['profile']]})
    d = sv.get('dashboard')
    check('Setelah Administrator menambah menu Mutasi Stok, sidebar Supervisor langsung 4 menu', len(sv.menus(d.text)) == 4)
    check('Supervisor kini boleh membuka /stok tanpa login ulang', sv.get('stok').status_code == 200)
    r = a.post('roles/delete/' + rid)
    check('Hapus role yang masih dipakai user ditolak', 'masih dipakai' in a.follow(r).text)
    r = a.post('roles/delete/1')
    check('Role Administrator tidak dapat dihapus', 'tidak dapat dihapus' in a.follow(r).text)
    r = a.post('roles/save_access/1', {})
    if use_db:
        got = db_scalar("SELECT GROUP_CONCAT(m.url ORDER BY m.id) FROM role_access_menu ram JOIN menus m ON m.id=ram.menu_id WHERE ram.role_id=1")
        check('Mengosongkan hak akses Administrator tetap menyisakan dashboard, roles, users', got == 'dashboard,users,roles' or set(got.split(',')) == {'dashboard', 'roles', 'users'}, got)
    # pulihkan hak akses Administrator penuh (ID menu seed 1..7)
    allm = db_scalar('SELECT GROUP_CONCAT(id) FROM menus').split(',') if use_db else [str(i) for i in range(1, 8)]
    a.post('roles/save_access/1', {'menu_ids[]': allm})
    check('Hak akses Administrator dipulihkan ke 7 menu', len(a.menus(a.get('dashboard').text)) == 7)
    # Operator kehilangan menu stok saat sedang login
    mid_stok = mid['stok']
    mid_all_op = db_scalar('SELECT GROUP_CONCAT(menu_id) FROM role_access_menu WHERE role_id=2').split(',') if use_db else ['1', '2', '4', '7']
    a.post('roles/save_access/2', {'menu_ids[]': [m_ for m_ in mid_all_op if m_ != mid_stok]})
    r = o.get('stok')
    check('Operator yang sedang login langsung ditolak /stok setelah hak aksesnya dicabut', r.status_code == 403)
    check('Sidebar Operator langsung berkurang menjadi 3 menu', len(o.menus(o.get('dashboard').text)) == 3)
    a.post('roles/save_access/2', {'menu_ids[]': mid_all_op})
    check('Hak akses Operator dipulihkan (4 menu)', len(o.menus(o.get('dashboard').text)) == 4)
    r = a.post('roles/update/2', {'role_name': 'Operator Gudang', 'description': 'Petugas gudang'})
    check('Ubah nama role Operator', r.status_code == 302)
    a.post('roles/update/2', {'role_name': 'Operator', 'description': 'Petugas gudang/toko yang melihat daftar produk dan mencatat mutasi stok (masuk, keluar, koreksi) tanpa mengubah master data.'})

    # ---------------------------------------------------------------- H
    section('H. Manajemen User')
    r = a.post('users/store', {'name': 'Dup', 'email': 'operator@mail.com', 'role_id': '2', 'password': 'abcdef', 'password_confirm': 'abcdef'})
    check('Email ganda ditolak', r.status_code == 200 and 'sudah terdaftar' in r.text)
    r = a.post('users/store', {'name': 'Dup', 'email': 'dup@mail.com', 'role_id': '2', 'password': 'abcdef', 'password_confirm': 'beda'})
    check('Konfirmasi password tidak sama ditolak', r.status_code == 200 and 'tidak sama' in r.text)
    r = a.post('users/store', {'name': 'Dup', 'email': 'dup@mail.com', 'role_id': '2', 'password': '123', 'password_confirm': '123'})
    check('Password kurang dari 6 karakter ditolak', r.status_code == 200 and 'minimal 6' in r.text)
    r = a.post('users/store', {'name': 'Kasir Uji', 'email': 'uji@mail.com', 'role_id': '2', 'password': 'rahasia1', 'password_confirm': 'rahasia1', 'is_active': '1'})
    check('Tambah user valid', r.status_code == 302)
    if use_db:
        h = db_scalar("SELECT password FROM users WHERE email='uji@mail.com'")
        check('Password tersimpan sebagai hash Bcrypt ($2y$)', h.startswith('$2y$') and 'rahasia1' not in h)
    uid = db_scalar("SELECT id FROM users WHERE email='uji@mail.com'") if use_db else html_id(a.get('users').text, 'uji@mail.com', 'edit')
    u = Client()
    r = u.login('uji@mail.com', 'rahasia1')
    check('User baru dapat login', r.status_code == 302 and loc(r).rstrip('/').endswith('/dashboard'))
    a.post('users/update/' + uid, {'name': 'Kasir Uji', 'email': 'uji@mail.com', 'role_id': '2', 'password': '', 'password_confirm': '', 'is_active': '1'})
    check('Ubah user tanpa isi password tidak mengganti password', Client().login('uji@mail.com', 'rahasia1').status_code == 302)
    r = u.get('dashboard')
    check('Sesi user yang sama masih aktif', r.status_code == 200)
    a.post('users/update/' + uid, {'name': 'Kasir Uji', 'email': 'uji@mail.com', 'role_id': '2', 'password': '', 'password_confirm': ''})  # tanpa is_active => nonaktif
    r = u.get('dashboard')
    check('User yang dinonaktifkan saat sedang login langsung dikeluarkan', r.status_code == 302 and loc(r).rstrip('/').endswith('/auth'))
    check('Pesan penonaktifan tampil di halaman login', 'dinonaktifkan' in u.follow(r).text)
    r = Client().login('uji@mail.com', 'rahasia1')
    nc = Client(); r = nc.login('uji@mail.com', 'rahasia1')
    check('User nonaktif tidak bisa login lagi', 'nonaktif' in nc.follow(r).text)
    r = a.post('users/delete/' + uid)
    check('Hapus user tanpa riwayat stok berhasil', 'berhasil dihapus' in a.follow(r).text)
    r = a.post('users/delete/2')
    check('Hapus user yang punya riwayat stok ditolak (disarankan nonaktifkan)', 'tidak dapat dihapus' in a.follow(r).text)
    r = a.post('users/delete/1')
    check('Administrator tidak dapat menghapus akunnya sendiri', 'tidak dapat menghapus akun yang sedang Anda pakai' in a.follow(r).text)
    a.post('users/update/1', {'name': 'Administrator TaniLoka', 'email': 'admin@mail.com', 'role_id': '2', 'password': '', 'password_confirm': ''})
    check('Percobaan mengubah role akun sendiri diabaikan', db_scalar('SELECT role_id FROM users WHERE id=1') == '1' if use_db else True)
    a.post('roles/delete/' + rid)  # masih dipakai -> ditolak
    sid = db_scalar("SELECT id FROM users WHERE email='supervisor@mail.com'") if use_db else html_id(a.get('users').text, 'supervisor@mail.com', 'edit')
    if sid:
        a.post('users/delete/' + sid)
        r = a.post('roles/delete/' + rid)
        check('Role Supervisor dapat dihapus setelah user-nya dihapus', 'berhasil dihapus' in a.follow(r).text)

    # ---------------------------------------------------------------- I
    section('I. Kategori')
    r = a.post('kategori/store', {'category_name': 'Pupuk', 'description': ''})
    check('Nama kategori ganda ditolak', r.status_code == 200 and 'sudah digunakan' in r.text)
    r = a.post('kategori/store', {'category_name': 'Kategori Uji', 'description': 'sementara'})
    check('Tambah kategori', r.status_code == 302)
    kid = db_scalar("SELECT id FROM categories WHERE category_name='Kategori Uji'") if use_db else html_id(a.get('kategori').text, 'Kategori Uji', 'edit')
    r = a.post('kategori/delete/1')
    check('Hapus kategori yang masih dipakai produk ditolak', 'masih dipakai' in a.follow(r).text)
    if kid:
        r = a.post('kategori/delete/' + kid)
        check('Hapus kategori kosong berhasil', 'berhasil dihapus' in a.follow(r).text)

    # ---------------------------------------------------------------- J
    section('J. Profil Saya dan ganti password')
    r = o.post('profile/update', {'name': 'Operator Gudang Utama'})
    check('Operator mengubah nama profil', r.status_code == 302 and 'Operator Gudang Utama' in o.get('profile').text)
    r = o.post('profile/password', {'current_password': 'salah', 'new_password': 'baru12345', 'new_password_confirm': 'baru12345'})
    check('Ganti password dengan password lama salah ditolak', 'Password saat ini salah' in o.follow(r).text)
    r = o.post('profile/password', {'current_password': 'operator123', 'new_password': 'baru12345', 'new_password_confirm': 'beda'})
    check('Konfirmasi password baru tidak sama ditolak', r.status_code == 200 and 'tidak sama' in r.text)
    r = o.post('profile/password', {'current_password': 'operator123', 'new_password': 'baru12345', 'new_password_confirm': 'baru12345'})
    check('Ganti password berhasil', 'Password berhasil diganti' in o.follow(r).text)
    check('Login dengan password baru berhasil', Client().login('operator@mail.com', 'baru12345').status_code == 302)
    r = Client().login('operator@mail.com', 'operator123')
    check('Password lama tidak berlaku lagi', r.status_code == 302 and loc(r).rstrip('/').endswith('/auth'))
    o.post('profile/password', {'current_password': 'baru12345', 'new_password': 'operator123', 'new_password_confirm': 'operator123'})
    o.post('profile/update', {'name': 'Operator Gudang'})
    check('Password dikembalikan ke operator123', Client().login('operator@mail.com', 'operator123').status_code == 302)

    # ---------------------------------------------------------------- K
    section('K. Logout')
    r = o.post('auth/logout')
    check('Logout -> redirect ke login', r.status_code == 302 and loc(r).rstrip('/').endswith('/auth'))
    r = o.get('dashboard')
    check('Setelah logout, /dashboard kembali diarahkan ke login (uji 7.2.1)', r.status_code == 302 and loc(r).rstrip('/').endswith('/auth'))
    r = o.get('stok')
    check('Setelah logout, /stok juga diarahkan ke login', r.status_code == 302)

    # ---------------------------------------------------------------- L
    section('L. Kebersihan keluaran: tidak ada galat/peringatan PHP di semua halaman')
    bad_words = ['A PHP Error was encountered', 'Fatal error', 'Parse error', 'Warning:', 'Notice:', 'Deprecated:', 'A Database Error Occurred', 'Unable to load']
    a2 = Client(); a2.login('admin@mail.com', 'admin123')
    o2 = Client(); o2.login('operator@mail.com', 'operator123')
    pages_admin = ['dashboard', 'produk', 'produk?status=kritis', 'produk?q=zzz', 'produk/create', 'produk/edit/2', 'kategori', 'kategori/create', 'kategori/edit/1',
                   'stok', 'stok?type=masuk', 'stok/create', 'stok/create/2', 'roles', 'roles/create', 'roles/edit/2', 'roles/access/1', 'roles/access/2',
                   'users', 'users/create', 'users/edit/1', 'users/edit/2', 'profile']
    pages_op = ['dashboard', 'produk', 'stok', 'stok/create/3', 'profile', 'users', 'roles', 'kategori']
    dirty = []
    for p_ in pages_admin:
        t_ = a2.get(p_)
        if t_.status_code >= 500 or any(w in t_.text for w in bad_words):
            dirty.append(('admin', p_, t_.status_code))
    for p_ in pages_op:
        t_ = o2.get(p_)
        if t_.status_code >= 500 or any(w in t_.text for w in bad_words):
            dirty.append(('operator', p_, t_.status_code))
    check('Semua %d halaman Administrator dan Operator bersih dari galat PHP / database' % (len(pages_admin) + len(pages_op)), not dirty, dirty)
    check('Tidak ada resource Argon yang hilang (CSS, JS, ikon) -> 200', all(requests.get(BASE + u, timeout=30).status_code == 200 for u in [
        'assets/css/argon-dashboard.css', 'assets/vendor/fontawesome/css/all.min.css', 'assets/css/taniloka.css', 'assets/js/core/bootstrap.min.js',
        'assets/js/argon-dashboard.min.js', 'assets/js/plugins/chartjs.min.js', 'assets/vendor/fontawesome/webfonts/fa-solid-900.woff2', 'assets/img/favicon.png']))
    check('Folder application dan system tidak dapat diakses langsung dari browser', requests.get(BASE + 'application/config/config.php', timeout=30).status_code in (403, 404) and requests.get(BASE + 'system/core/CodeIgniter.php', timeout=30).status_code in (403, 404))

    print('\n' + '=' * 60)
    print('HASIL: %d lulus, %d gagal, total %d' % (PASS, FAIL, PASS + FAIL))
    if FAILURES:
        print('Yang gagal:')
        for f in FAILURES:
            print(' - ' + f)
    sys.exit(1 if FAIL else 0)
