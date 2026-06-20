from locust import HttpUser, task, between
import re

class AirMinumUser(HttpUser):
    wait_time = between(1, 3)

    def on_start(self):
        # Ambil halaman login untuk mendapatkan CSRF token
        response = self.client.get("/login")
        # Cari token di HTML dengan regex
        match = re.search(r'<input[^>]*name="_token"[^>]*value="([^"]+)"', response.text)
        if not match:
            raise Exception("CSRF token not found in login page")
        csrf_token = match.group(1)

        self.client.post(
            "/login",
            data={
                "nik": "3312311090",
                "password": "password",
                "_token": csrf_token
            },
            name="Login"
        )

    @task(10)
    def dashboard(self):
        self.client.get("/dashboard")

    @task(8)
    def admin_dashboard(self):
        self.client.get("/admin/dashboard")

    @task(5)
    def staff(self):
        self.client.get("/staff")

    @task(5)
    def vansales(self):
        self.client.get("/vansales")

    @task(8)
    def stok_gudang(self):
        self.client.get("/stok-gudang")

    @task(6)
    def admin_stok(self):
        self.client.get("/admin/stok")

    @task(4)
    def barang_masuk_pabrik(self):
        self.client.get("/barang-masuk/pabrik")

    @task(4)
    def barang_masuk_vansales(self):
        self.client.get("/barang-masuk/van-sales")

    @task(4)
    def barang_keluar_distribusi(self):
        self.client.get("/barang-keluar/distribusi")

    @task(4)
    def barang_keluar_pabrik(self):
        self.client.get("/barang-keluar/pabrik")

    @task(3)
    def histori_distribusi(self):
        self.client.get("/admin/distribusi")

    @task(3)
    def laporan_vansales(self):
        self.client.get("/laporan-van-sales")