# 🎬 CinePhile Log

**İnternet Programcılığı II** dersi kapsamında geliştirilmiş, PHP ve JSON tabanlı kişisel film ve dizi izleme günlüğü uygulamasıdır.

## Projenin Amacı ve Çalışan Özellikler
Kullanıcıların izledikleri ve izlemek istedikleri filmleri kaydetmelerini, puanlamalarını, inceleme notu eklemelerini ve filtrelemelerini sağlayan kalıcı veri saklamalı web uygulamasıdır.

* **Tam CRUD Desteği:** Yeni film ekleme (`ekle.php`), listeleme ve arama (`index.php`), mevcut kaydı güncelleme (`duzenle.php`) ve silme (`sil.php`).
* **Kimlik Doğrulama ve Oturum Yönetimi:** `password_hash()` ve `password_verify()` ile güvenli giriş (`login.php`), PHP `$_SESSION` kontrolü ve güvenli çıkış (`logout.php`).
* **Kalıcı JSON Veri Saklama:** Veriler sunucu tarafında PHP ile okunup yazılır; her kayda `uniqid()` ile benzersiz kimlik atanır. Bozuk JSON durumunda mevcut verinin ezilmesini önleyen hata koruması bulunur.
* **Doğrulama ve Geri Bildirim:** Sunucu tarafında zorunlu alan ve puan aralığı (1-10) kontrolleri, boş liste ve boş arama sonuçları için bilgilendirici mesajlar.
* **localStorage Tercih Yönetimi:** Seçilen tema (Karanlık/Aydınlık Mod) ve son durum filtresi (`Tümü`, `İzlendi`, `İzlenecek`) tarayıcıda saklanır ve sayfa yenilendiğinde otomatik uygulanır.

## Kurulum ve Çalıştırma
1. Proje klasörünü XAMPP dizinine yerleştirin: `C:\xampp\htdocs\cinephile-log` *(Mac kullanıyorsanız: `/Applications/XAMPP/htdocs/cinephile-log`)*
2. XAMPP Kontrol Panelinden **Apache** servisini başlatın (Varsayılan port: `80`).
3. Tarayıcıdan açılış adresine gidin: `http://localhost/cinephile-log/login.php`

## Veri Dosyalarının Konumu
* `data/movies.json`: Film kayıtlarının tutulduğu JSON dosyası.
* `data/users.json`: Hashlenmiş demo kullanıcı bilgilerinin tutulduğu JSON dosyası.
* `data/.htaccess`: `data/` dizinine tarayıcı üzerinden doğrudan erişimi engelleyen Apache güvenlik kuralı.

## Demo Hesabı Giriş Bilgileri
* **Kullanıcı Adı:** `admin`
* **Parola:** `123456`

## localStorage Kullanımı
* `cinephile_theme`: Kullanıcının seçtiği arayüz temasını (`light` veya `dark`) saklar.
* `cinephile_status_filter`: Kullanıcının seçtiği son durum filtresini (`Tümü`, `İzlendi`, `İzlenecek`) saklar.
* Güvenlik gereği parola, parola hashi veya oturum yetkisi `localStorage` içerisinde saklanmaz.