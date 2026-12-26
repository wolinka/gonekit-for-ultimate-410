[🇹🇷 Türkçe (Turkish)](README-tr.md) | [🇬🇧 English](README.md)

# GoneKit: URL Tools for Ultimate 410

[Ultimate 410](https://wordpress.org/plugins/ultimate-410/) eklentisinin URL tablosuna Post ID sütunu, yazı etiketleri, etiket filtresi, URL araması ve toplu etiketleme ekleyen bir WordPress eklentisi.

## 🚀 Özellikler

* **Post ID Sütunu:** Her 410 kuralının arkasındaki yazının kimliğini ve yazı tipini, düzenleme ekranına bağlantıyla gösterir. Çöpteki yazılar da bulunur.
* **Etiketler Sütunu:** O yazının etiketlerini listeler; her etiket, o etikete göre süzülmüş yazı listesine gider.
* **Etiket Filtresi:** Yalnızca yazısı seçilen etiketi taşıyan kuralları gösterir.
* **URL Araması:** Tabloyu kural URL'sinin herhangi bir parçasına göre süzer.
* **Toplu Etiketleme:** Kuralları seçin, bir ya da birkaç etiket adı yazın; eşleşen tüm yazılara tek adımda eklenir.
* **Veri Saklamaz:** Eklenti seçenek ya da veritabanı tablosu tutmaz.

## ⚙️ Kurulum

1. [Ultimate 410](https://wordpress.org/plugins/ultimate-410/) eklentisini kurup etkinleştirin.
2. Klasörü `/wp-content/plugins/` dizinine `gonekit-for-ultimate-410` adıyla yükleyin.
3. Eklentiyi WordPress'teki **Eklentiler** menüsünden etkinleştirin.
4. Yeni sütunları, filtreyi ve toplu etiket formunu görmek için **Ayarlar > Ultimate 410** sayfasına gidin.

## 🔧 Nasıl Çalışır

Eklenti, her kuralın tam yolunu yazının kalıcı bağlantısıyla karşılaştırır. Aynı slug farklı bir dizinde geçiyorsa eşleşme sayılmaz. Çöpteki yazıların eski yolları da kontrol edilir. Tek bir yazı belirlenemezse tabloda kimlik gösterilmez ve etiket eklenmez. Regex kuralları hiçbir yazıyla eşleştirilmez.

Tablonun üstündeki arama kutusuyla kuralları URL'nin herhangi bir parçasına göre (örn: `music/leona`), etiket listesiyle de yalnızca o etiketi taşıyan yazıların kurallarını süzebilirsiniz.

Toplu etiketlemek için kuralları işaretleyin, **Add Tags to Selected URLs** bölümüne etiket adlarını virgülle ayırarak yazın ve gönderin. Yalnızca etiket destekleyen ve düzenleme yetkiniz olan yazılar değişir.

Ultimate 410 tablosunu değiştirmek için bir hook sunmadığından, eklenti ayar ekranında tablo sınıfını değiştirir. Ultimate 410'un ileriki bir sürümü bu kısmı değiştirirse eklenti ayar sayfasında bir uyarı gösterir ve özgün tabloyu yerinde bırakır.

## 📁 Dosya Yapısı

```
gonekit-for-ultimate-410/
├── gonekit-for-ultimate-410.php    # Ana eklenti dosyası: başlatma, AJAX işleyicisi
├── includes/
│   ├── post-matching.php           # Kural ve yazı eşleştirme
│   └── class-url-table-addon.php   # Genişletilmiş UrlTable sınıfı
├── assets/
│   ├── css/admin.css               # Tablo ve form stilleri
│   └── js/admin.js                 # Toplu etiketleme
├── readme.txt                      # WordPress.org readme dosyası
└── LICENSE
```

## 🛠️ Gereksinimler

- WordPress 6.5 veya üzeri
- PHP 7.4 veya üzeri
- Ultimate 410 eklentisinin kurulu ve etkin olması (1.2.0 ile test edildi)

## ℹ️ Ultimate 410 Hakkında

Bu eklenti, tiny web'in [Ultimate 410](https://wordpress.org/plugins/ultimate-410/) eklentisi için bir uzantıdır. Bağımsız bir projedir; Ultimate 410'un yazarlarıyla bir bağlantısı yoktur ve onlar tarafından desteklenmemektedir.

## 🤝 Katkı

Pull request'ler memnuniyetle karşılanır. Büyük değişiklikler için lütfen önce bir issue açarak ne yapmak istediğinizi tartışın!

---
Built by [Özlem Çimen](https://www.linkedin.com/in/ozlemcimen/) — 
Enterprise WordPress consulting at [Wolinka](https://wolinka.com.tr)
