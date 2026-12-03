app/ 	   	  => pusat logika aplikasi, terutama model dan controller

routes/    	  => tempat mendaftarkan URL atau halaman web yang bisa diakses

Resources/views/  => tempat menyimpan file tampilan dengan ektensi .blade.php

.env 		  => file konfigurasi rahasia seperti database(menyesuaikan basisdata yang telah dibuat), email, dan 		     kredensial lain.





**cara membuat Project laravel di terminal:**

=> *composer create-project laravel/laravel (nama project)*









***MODEL	   = ?***

***MIGRATIONS = MEMBUAT TABEL + KOLOM***

**cara membuat model + skema migrasi:**

* membuat file di di dalam folder model

&#x20;   => 	p*hp artisan make:model (nama model) -m*



* pada direktori database/migrations 

&#x20;   => 	berfungsi untuk membuat rancangan tabel dengan tipe data dan nama kolom



* cara menjalankan migrasi ke mariaDB (mengirim tabel yang sudah dibuat ke database mysql):

&#x20;   => 	*php artisan migrate*









konfigurasi Model Eloquent:

Agar data dapat dimasukkan melalui teknik mass-assignment tanpa eror  MassAssignmentException, 

tambahkan atribut protected $guarded = \['id']; pada model  di folder app/Models/: 

=> *use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;*

*=> use HasFactory;* 

*=> protected $guarded = \['id'];* 









**cara membuat seeder (data awal)** / cara memasukkan isi data pada tabel dan kolom yang sudah dibuat tadi:

* buat file seeder terlebih dahulu untuk memasukkan data

&#x20;   => 	*php artisan make:seeder (nama seeder)*



* isi data di dalam fil seeder yang sudah dibuat

&#x20;   => 	isi di dalam *public function run(): void {}* 



* jalankan perintah pengisian data/ mengirim isi data ke database mysql:

&#x20;   => 	*php artisan db:seed --class=(nama seeder)*



















