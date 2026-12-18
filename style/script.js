const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

const SOLUTIONS_FALLBACK = [
  {
    id: "ag-teknolojileri",
    title: "Ağ Teknolojileri",
    desc: "Kampüs ağlarından SD-WAN'a, ağ güvenliğinden merkezi yönetime kadar üretici bağımsız yaklaşımla tasarlanan ağ altyapıları kuruyoruz.",
    img: "images/suti17.png",
    content: [
      "Bulut servisleri, güvenlik sistemleri, kurumsal uygulamalar, haberleşme platformları ve kullanıcı deneyimi doğrudan ağ performansına bağlıdır. Bu nedenle ağ teknolojilerini yalnızca cihazları birbirine bağlayan bir yapı olarak değil, kurumların operasyonel sürekliliğini ve dijital dönüşümünü destekleyen kritik bir platform olarak ele alıyoruz.",
      "Kampüs ve kurumsal ağ çözümlerinden veri merkezi ağlarına, SD-WAN ve şube bağlantılarından ağ güvenliği çözümlerine, merkezi yönetim ve otomasyondan ağ izleme ve görünürlüğe kadar geniş bir çözüm yelpazesiyle çalışıyoruz.",
      "Özellikle kablosuz ağ projelerinde, uluslararası kabul görmüş RF analiz ve doğrulama platformları kullanarak tasarım, doğrulama ve optimizasyon çalışmaları gerçekleştiriyoruz; bu sayede kapsama ve kapasite planlaması sahada test edilmiş verilere dayanıyor.",
      "Ağ teknolojilerinde üretici bağımsız (vendor-neutral) bir yaklaşım benimsiyoruz. Alanında lider üreticilerle çalışıyor ve global teknoloji üreticilerinin çözümlerini kurumların ihtiyaçlarına göre değerlendiriyoruz; böylece size değil, tek bir markaya değil, ihtiyacınıza en uygun teknolojiyi öneriyoruz.",
      "Doğru tasarlanmış bir ağ altyapısı; uzun ömürlü yatırım, operasyonel süreklilik, yeni teknolojilere uyum, kolay yönetilebilirlik ve düşük toplam sahip olma maliyeti sağlar. Amacımız, bugünün trafiğini sorunsuz taşırken yarının büyümesine de yer bırakan bir ağ kurmaktır."
    ]
  },
  {
    id: "veri-merkezi-teknolojileri",
    title: "Veri Merkezi Teknolojileri",
    desc: "Sunucu ve iş yükü platformlarından hiper yakınsak (HCI) altyapılara, felaket kurtarmadan veri korumaya kadar uçtan uca veri merkezi mimarileri tasarlıyoruz.",
    img: "images/suti6.png",
    content: [
      "Bulut servisleri, güvenlik sistemleri, kurumsal uygulamalar, haberleşme platformları ve kullanıcı deneyimi doğrudan ağ ve veri merkezi performansına bağlıdır. Bu nedenle veri merkezi teknolojilerini, kurumların operasyonel sürekliliğini ve dijital dönüşümünü destekleyen kritik bir platform olarak tasarlıyoruz.",
      "Sunucu ve iş yükü platformları, sanallaştırma ve özel bulut, veri depolama sistemleri, veri koruma ve yedekleme, iş sürekliliği ve felaket kurtarma, hiper yakınsak altyapılar (HCI), veri merkezi ağı ve güvenliği ile izleme/yönetim/operasyon olmak üzere sekiz ayrı çözüm alanında hizmet veriyoruz.",
      "Doğru tasarlanmış bir veri merkezi altyapısı; iş sürekliliğini sağlar, veri güvenliğini artırır, kesintileri minimize eder, operasyonel verimlilik sunar, ölçeklenebilir büyüme imkânı tanır ve felaket senaryolarına karşı korur.",
      "Veri merkezi projelerinde de üretici bağımsız (vendor-neutral) yaklaşımımızla hareket ediyor; kurumların ihtiyaçlarını analiz ederek en uygun mimariyi tasarlıyoruz. Alanında lider teknoloji üreticilerinin çözümlerini değerlendirerek teknik ve operasyonel gereksinimlere en uygun altyapıyı hayata geçiriyoruz.",
      "Sonuç olarak; verinizin güvenliğini, erişilebilirliğini ve ölçeklenebilirliğini aynı anda gözeten, kurumunuzun büyüklüğüne uygun bir veri merkezi çözümü sunuyoruz."
    ]
  },
  {
    id: "siber-guvenlik-teknolojileri",
    title: "Siber Güvenlik Teknolojileri",
    desc: "Yeni nesil güvenlik duvarından EDR/XDR'a, SIEM'den pentest ve güvenlik farkındalığına kadar üretici bağımsız bir siber güvenlik mimarisi kuruyoruz.",
    img: "images/suti5.png",
    content: [
      "Siber güvenliği yalnızca bir teknoloji yatırımı değil, kurumsal dayanıklılığı ve iş sürekliliğini sağlayan kritik bir yapı taşı olarak görüyoruz. Üretici bağımsız yaklaşımımızla kurumların risk profillerini analiz ederek en uygun güvenlik mimarisini tasarlıyor ve hayata geçiriyoruz.",
      "Doğru yapılandırılmamış bir güvenlik altyapısı; hizmet kesintilerine, kritik veri kayıplarına, finansal zararlara, yasal ve düzenleyici yaptırımlara, kurumsal itibar kaybına ve müşteri güveninin zedelenmesine yol açabilir. Siber güvenlik yatırımlarının temel amacı bu riskleri azaltmak, iş sürekliliğini korumak, kurumsal verileri güvence altına almak, tehditlere karşı görünürlük sağlamak, olaylara hızlı müdahale edebilmek, kurumsal dayanıklılığı artırmak ve mevzuat/uyumluluk gereksinimlerini karşılamaktır.",
      "Uzun vadeli kurguladığımız çözüm alanlarımız arasında ağ güvenliği ve yeni nesil firewall sistemleri, endpoint security platformları, EDR/XDR çözümleri, SIEM ve merkezi log yönetimi, veri koruma ve DLP çözümleri, e-posta ve kullanıcı güvenliği, kimlik ve erişim yönetimi (IAM) yer alır.",
      "Bunlara ek olarak güvenlik operasyonları ve sürekli izleme, siber tehdit istihbaratı (CTI), zafiyet yönetimi ve güvenlik değerlendirmeleri, penetrasyon testleri (pentest) ile güvenlik farkındalık ve uyumluluk çalışmalarını da kapsamlı şekilde sunuyoruz.",
      "Amacımız saldırıları yalnızca engellemek değil; kurumların güvenli, sürdürülebilir ve dayanıklı bir yapıya kavuşmasını sağlamaktır."
    ]
  },
  {
    id: "haberlesme-cagri-merkezi-teknolojileri",
    title: "Haberleşme ve Çağrı Merkezi Teknolojileri",
    desc: "Kurumsal IP telefon ve santral sistemlerinden çağrı merkezi platformlarına, birleşik iletişimden raporlama ve performans analizine uzanan çözümler sunuyoruz.",
    img: "images/suti13.jpeg",
    content: [
      "İletişim, kurumların müşterileri, iş ortakları ve çalışanları ile kurduğu en kritik bağlardan biridir. Müşterilerin kuruma ilk ulaşma deneyimi, çalışanların iş birliği süreçleri ve operasyonların kesintisiz yürütülmesi büyük ölçüde iletişim altyapılarının performansına bağlıdır.",
      "Özellikle çağrı merkezi yapıları; yalnızca çağrı karşılayan sistemler değil, müşteri deneyimini yöneten, hizmet kalitesini ölçen ve operasyonel verimliliği artıran stratejik platformlar haline gelmiştir. Doğru tasarlanmış bir haberleşme ve çağrı merkezi altyapısı; müşteri memnuniyetini artırır, hizmet kalitesini yükseltir, operasyonel verimlilik sağlar, iş birliğini güçlendirir, kurumsal iletişimi kesintisiz hale getirir ve ölçülebilir/yönetilebilir süreçler oluşturur.",
      "Çözüm alanlarımız arasında kurumsal IP telefon ve santral sistemleri, çağrı merkezi platformları, birleşik iletişim çözümleri ve video konferans/iş birliği sistemleri yer alır.",
      "Bunlara ek olarak ses kayıt ve kalite yönetim sistemleri, operatör konsolu ve yönetim platformları ile raporlama ve performans analiz sistemleriyle iletişim altyapınızın performansını ölçülebilir kılıyoruz.",
      "Her çağrı bir müşteri deneyimi, her iletişim bir kurum itibarıdır — bu yaklaşımla kurulan altyapılar, işletmenizin büyüklüğüne ve sektörüne uygun uçtan uca haberleşme çözümleri sunar."
    ]
  },
  {
    id: "fiziksel-guvenlik-teknolojileri",
    title: "Fiziksel Güvenlik Teknolojileri",
    desc: "IP kamera ve video yönetim sistemlerinden geçiş kontrolüne, plaka tanımadan entegre güvenlik platformlarına kadar bütünleşik fiziksel güvenlik çözümleri kuruyoruz.",
    img: "images/suti1.png",
    content: [
      "Kurumların çalışanlarını, tesislerini, kritik varlıklarını ve operasyonlarını koruyabilmesi için fiziksel güvenlik sistemleri önemli bir role sahiptir. Günümüzde fiziksel güvenlik yalnızca olayları kayıt altına alan sistemlerden ibaret değildir; modern güvenlik platformları olayların tespit edilmesi, analiz edilmesi, alarm üretilmesi ve hızlı müdahale süreçlerinin yönetilmesini sağlayan bütünleşik yapılara dönüşmüştür.",
      "Çözüm alanlarımız arasında video yönetim sistemleri (VMS), IP kamera sistemleri, geçiş kontrol sistemleri ve ziyaretçi yönetim sistemleri yer alır.",
      "Bunlara ek olarak plaka tanıma sistemleri, merkezi izleme ve alarm yönetimi ile entegre güvenlik platformlarıyla, kurumunuzun tüm fiziksel güvenlik katmanlarını tek bir yönetilebilir yapı altında birleştiriyoruz.",
      "Doğru kurgulanan bir fiziksel güvenlik altyapısı; çalışan ve ziyaretçi güvenliğini artırır, kritik varlıkların korunmasını sağlar, iş sürekliliğini destekler, güvenlik risklerini azaltır, olaylara hızlı müdahale imkânı sunar ve merkezi izleme/yönetim kabiliyeti kazandırır.",
      "Güvenlik yalnızca bir olayı kaydetmek değil, olayı gerçekleşmeden önce fark edebilmek ve doğru aksiyonu alabilmektir; çözümlerimizi bu bakış açısıyla tasarlıyoruz."
    ]
  },
  {
    id: "altyapi-kablolama-teknolojileri",
    title: "Altyapı ve Kablolama Teknolojileri",
    desc: "Yapısal kablolamadan fiber optik altyapıya, enerji/UPS'ten sertifikasyon ve test hizmetlerine kadar kendi proje ve saha ekiplerimizle uçtan uca hizmet veriyoruz.",
    img: "images/suti4.png",
    content: [
      "Tüm teknoloji yatırımlarının temelinde güçlü, standartlara uygun ve sürdürülebilir bir altyapı bulunur. Ağ sistemlerinden veri merkezlerine, güvenlik çözümlerinden haberleşme sistemlerine kadar tüm teknolojiler fiziksel altyapı üzerine inşa edilir; sağlam bir temel olmadan güçlü bir teknoloji ekosistemi oluşturulamaz.",
      "Yanlış planlanmış veya standartlara uygun olmayan altyapılar; performans kayıplarına, kesintilere, güvenlik risklerine, yüksek bakım maliyetlerine ve büyüme/dönüşüm kısıtlamalarına yol açar. Doğru tasarlanmış altyapılar ise uzun ömürlü yatırım, operasyonel süreklilik, yeni teknolojilere uyum, yönetilebilirlik ve düşük toplam sahip olma maliyeti sağlar.",
      "Çözüm alanlarımız arasında yapısal kablolama sistemleri, fiber optik altyapılar, veri merkezi kablolama çözümleri ve kabinet/rack sistemleri yer alır. Bunlara enerji ve UPS altyapıları, topraklama ve çevresel altyapılar ile sertifikasyon ve test hizmetleri eklenir.",
      "Kendi proje ve saha ekiplerimizle; keşif ve ihtiyaç analizlerini gerçekleştiriyor, altyapı projelerini tasarlayıp projelendiriyor, uygulama ve kurulum süreçlerini yönetiyor, test ve sertifikasyon çalışmalarını gerçekleştiriyor, dokümantasyon ve devreye alma süreçlerini tamamlıyoruz.",
      "Böylece görünmeyen ama kurumun tüm dijital operasyonunun üzerine oturduğu bu temel katmanı, uzun vadeli düşünerek bir kez doğru kuruyoruz."
    ]
  },
  {
    id: "kurumsal-yazilim-platform-cozumleri",
    title: "Kurumsal Yazılım ve Platform Çözümleri",
    desc: "DMS platformumuzla izleme, alarm yönetimi, raporlama ve entegrasyonu tek çatı altında toplayan kuruma özel yazılım çözümleri geliştiriyoruz.",
    img: "images/suti2.png",
    content: [
      "Günümüzde kurumlar çok sayıda teknoloji yatırımı yapmakta, ancak bu sistemlerden üretilen verilerin anlamlandırılması ve operasyonel süreçlerin yönetilmesi giderek daha kritik hale gelmektedir. Dukasoft çatısı altında geliştirdiğimiz DMS platformu, tam da bu ihtiyaca cevap verir.",
      "DMS; ağ cihazlarından sunuculara, güvenlik sistemlerinden operasyonel süreçlere kadar farklı kaynaklardan gelen veriyi tek bir masaüstü, mobil ve web arayüzünde birleştirerek operasyonel görünürlük sağlar, süreçleri ölçülebilir hale getirir, problem tespit ve müdahale sürelerini azaltır, veriye dayalı karar almayı destekler, verimliliği artırır ve kullanıcı deneyimini iyileştirir.",
      "Çözüm alanlarımız arasında izleme ve görünürlük platformları, alarm ve olay yönetim sistemleri, operasyon yönetim platformları ve mobil/web uygulamaları yer alır.",
      "Bunlara dashboard ve raporlama sistemleri, kullanıcı deneyimi ve servis kalitesi analizleri, kuruma özel yazılım geliştirme ile entegrasyon ve otomasyon çözümleri eklenir.",
      "Amacımız; kurumunuzun farklı sistemlerden gelen verilerini tek bir platformda anlamlı, izlenebilir ve aksiyon alınabilir hale getirmektir."
    ]
  },
  {
    id: "analiz-bakim-danismanlik-hizmetleri",
    title: "Analiz, Bakım ve Danışmanlık Hizmetleri",
    desc: "Health check, bakım/destek modelleri, Wi-Fi/RF analiz, fiziksel altyapı danışmanlığı ve sertifikasyon/ölçüm hizmetleriyle sistemlerinizi sürekli sağlıklı tutuyoruz.",
    img: "images/suti12.jpeg",
    content: [
      "Teknoloji yatırımlarının başarısı yalnızca doğru ürün seçimiyle değil, sistemlerin düzenli olarak analiz edilmesi, izlenmesi ve sürekli iyileştirilmesiyle mümkündür. Dukasim olarak kurumların BT altyapılarını yalnızca kurmuyor, performansını ölçüyor, risklerini analiz ediyor ve sürdürülebilir operasyonlar için danışmanlık sağlıyoruz.",
      "Health check hizmetlerimiz kapsamında teknoloji ve altyapı analizleri, sistem/veri merkezi değerlendirmeleri, performans ve kapasite analizleri ile risk ve iyileştirme raporları sunuyoruz.",
      "Bakım ve destek hizmetlerimiz; süre bazlı destek modelleri, proaktif bakım hizmetleri, yönetilen hizmet modelleri ve uzaktan/yerinde destek seçenekleriyle sistemlerinizin kesintisiz çalışmasını güvence altına alır.",
      "Wi-Fi ve RF analiz çalışmalarımızda kablosuz ağ sağlık kontrolleri, RF analizleri ve optimizasyon, kapsama/kapasite analizleri ve Ekahau tabanlı Wi-Fi analizlerini kullanıyoruz; fiziksel altyapı ve veri merkezi danışmanlığımızda sistem odası uygunluk analizleri, enerji/çevresel değerlendirme, veri merkezi altyapı kontrolleri ve kablolama değerlendirmeleri yapıyoruz.",
      "Sertifikasyon ve ölçüm hizmetlerimiz Fluke kablolama testleri, fiber optik ölçüm ve sertifikasyon, performans doğrulama çalışmaları ve altyapı uygunluk raporlamalarını kapsar."
    ]
  }
];

let SOLUTIONS = SOLUTIONS_FALLBACK;

// Bize Güvenen Kurumlar bölümü için yedek (sabit) veri — admin panelinden
// eklenen kurumlar varsa loadLiveContent() bunun yerine geçer.
const REFERENCES_FALLBACK = [
  { name: "TAV Havalimanları" },
  { name: "Arkas" },
  { name: "Vestel" },
  { name: "Acıbadem" },
  { name: "Bosch" },
  { name: "Radisson Blu" },
  { name: "Swissôtel Hotels & Resorts" },
  { name: "Maxx Royal Resorts" },
  { name: "Ramada by Wyndham" },
  { name: "Park Inn" },
  { name: "Corendon Airlines" },
  { name: "Türk Tuborg" },
  { name: "İzmirgaz" },
  { name: "Dilek Holding" },
  { name: "Elginkan" },
  { name: "Bambi Yatak Sanatı" },
  { name: "Abalıoğlu" },
  { name: "Euro Gıda" },
  { name: "Ege Endüstri" },
  { name: "Eldor Corporation" },
  { name: "Batıçim" },
  { name: "Altekma Group" },
  { name: "Amcor" },
  { name: "Ege Fren" },
  { name: "Vedaş" },
  { name: "Baylan High Class" },
  { name: "Xanadu High Class" },
  { name: "Birsev Hukuk" },
  { name: "İnci Sigorta" },
  { name: "Ege Ev Ürünleri" },
  { name: "Kansai Altan" },
  { name: "İzmir Ticaret Odası" },
  { name: "Türk Eczacıları Birliği" },
  { name: "Erk Holding" },
  { name: "Bayraktar" },
  { name: "İzO" },
  { name: "TACS Güvenlik Çözümleri" },
  { name: "Polat Group Holding" },
  { name: "Magdeburger Sigorta" },
  { name: "Port Nature" },
  { name: "Sixt Rent a Car" },
  { name: "Villasepeti.com" }
];

let REFERENCES = REFERENCES_FALLBACK;
// dukasim.com.tr/is-ortaklarimiz/ sayfasından indirdiğiniz logo dosyalarını
// (aynı adlarla) bu klasöre koymanız yeterli — eski site kapansa bile
// çalışmaya devam eder. Aşağıdaki 6 satır (isim yerine "İş Ortağı X" yazan)
// kaynak sayfada dosya adı marka adını belli etmiyordu (ör. "indir.png",
// "images.png"); doğru marka adını siz eklerseniz `name` alanını güncellemeniz
// yeterli, `src` zaten doğru dosyaya işaret ediyor.
const PARTNER_LOGOS_FALLBACK = [
  { name: "Unify", src: "images/partners/unify.png" },
  { name: "Tegsoft", src: "images/partners/tegsoft-logo.jpg" },
  { name: "3CX", src: "images/partners/3cx-logo-150x150-1.png" },
  { name: "Avaya", src: "images/partners/avaya-logo-150x150-2.png" },
  { name: "LG Ericsson", src: "images/partners/lgericson-150x150-1.png" },
  { name: "HPE Aruba Networking", src: "images/partners/hpe-aruba-networking-logo-png_seeklogo-616032.png" },
  { name: "Huawei", src: "images/partners/huawei-logo-150x150-1.png" },
  { name: "Extreme Networks", src: "images/partners/extreme-networks-logo-png_seeklogo-491582.png" },
  { name: "Cisco", src: "images/partners/cisco-seeklogo_page-0001.jpg" },
  { name: "Peplink", src: "images/partners/peplink-logo-150x150-1.png" },
  { name: "Hewlett Packard Enterprise", src: "images/partners/hewlett-packard-enterprise-logo-png_seeklogo-270334.png" },
  { name: "Dell EMC", src: "images/partners/dell-emc-logo-png_seeklogo-306546.png" },
  { name: "Silver Peak", src: "images/partners/silver-peak-logo-png_seeklogo-267178.png" },
  { name: "Nutanix", src: "images/partners/nutanix-logo-png_seeklogo-512186.png" },
  { name: "Zerto", src: "images/partners/zerto-logo-150x150-1.png" },
  { name: "QNAP", src: "images/partners/qnap-logo-150x150-1.png" },
  { name: "Synology", src: "images/partners/synology-logo-150x150-1.png" },
  { name: "İş Ortağı 1", src: "images/partners/indir.png" },
  { name: "Pure Storage", src: "images/partners/purestorage-logo-150x150-1.png" },
  { name: "Fortinet", src: "images/partners/fortinet-logo-png_seeklogo-251031.png" },
  { name: "Palo Alto Networks", src: "images/partners/palo-alto-networks-logo-png_seeklogo-384891.png" },
  { name: "Sophos", src: "images/partners/sophos-logo-png_seeklogo-380354.png" },
  { name: "Coslat", src: "images/partners/coslat-150x150-1.jpg" },
  { name: "Check Point", src: "images/partners/check-point-logo-150x150-1.png" },
  { name: "Trend Micro", src: "images/partners/trend-micro-logo-150x150-1.png" },
  { name: "Check Point Harmony", src: "images/partners/harmony-150x150-1.png" },
  { name: "Trellix", src: "images/partners/trellix-logo-png_seeklogo-510242.png" },
  { name: "Acronis", src: "images/partners/acronis-logo-png_seeklogo-301974.png" },
  { name: "Amazon Web Services (AWS)", src: "images/partners/amazon-web-services-aws-logo-png_seeklogo-319188.png" },
  { name: "İş Ortağı 2", src: "images/partners/basin-16-11-2.jpg" },
  { name: "Axis Communications", src: "images/partners/axis-communications-logo-png_seeklogo-14777.png" },
  { name: "İş Ortağı 3", src: "images/partners/Kir9UtV4miC2EQyiBMqo7S.png" },
  { name: "Panasonic", src: "images/partners/Panasonic-Logo-150x150-1.jpg" },
  { name: "Dahua Technology", src: "images/partners/Dahua_Technology_logo.jpg" },
  { name: "Hikvision", src: "images/partners/hikvision-logo-png_seeklogo-223929.png" },
  { name: "Milestone Systems", src: "images/partners/milestone-systems-logo-png_seeklogo-379519.png" },
  { name: "İş Ortağı 4", src: "images/partners/images.png" },
  { name: "Microsoft", src: "images/partners/microsoft-logo-png_seeklogo-273654.png" },
  { name: "VMware by Broadcom", src: "images/partners/vmware-by-broadcom-logo-png_seeklogo-508529.png" },
  { name: "Veeam", src: "images/partners/veeam-logo-png_seeklogo-613657.png" },
  { name: "Jabra", src: "images/partners/jabra-headsets-logo-png_seeklogo-442434.png" },
  { name: "Logitech", src: "images/partners/logitech-logo-png_seeklogo-300760.png" },
  { name: "Barco", src: "images/partners/barco-logo-png_seeklogo-474407.png" },
  { name: "Webex", src: "images/partners/webex-logo-png_seeklogo-306698.png" },
  { name: "Lenovo", src: "images/partners/lenovo-logo-png_seeklogo-463318.png" },
  { name: "Dell", src: "images/partners/dell-logo-png_seeklogo-298503.png" },
  { name: "HP", src: "images/partners/hp-logo-png_seeklogo-265723.png" },
  { name: "Asus", src: "images/partners/asus-logo-png_seeklogo-12597.png" },
  { name: "İş Ortağı 5", src: "images/partners/sddefault.jpg" },
  { name: "CommScope", src: "images/partners/commscope-logo-png_seeklogo-231635.png" },
  { name: "İş Ortağı 6", src: "images/partners/images-1.png" },
  { name: "Legrand", src: "images/partners/legrand-logo-150x150-1.png" },
  { name: "ZKTeco", src: "images/partners/zkteco-logo-png_seeklogo-297954.png" },
  { name: "Honeywell", src: "images/partners/honeywell-logo-png_seeklogo-67766.png" }
];

const BLOG_POSTS_FALLBACK = [
  {
    id: "network-kullanim-alanlari",
    tag: "Network Çözümleri",
    readTime: "2 dk okuma",
    title: "Network Sistemlerinin Kullanım Alanları",
    excerpt: "Kurumsal ağların bugün neden vazgeçilmez olduğuna ve network sistemlerinin işletmelere en çok fayda sağladığı altı alana kısaca göz atıyoruz.",
    img: "images/blog-network.svg",
    content: [
      "Rekabetin arttığı her sektörde, işletmelerin teknolojiye dayalı, ölçeklenebilir altyapılara duyduğu ihtiyaç da aynı oranda büyüyor. Bu noktada network sistemleri, artık \"olsa iyi olur\" değil, günlük operasyonların üzerinde yükseldiği temel bir katman haline geldi. Dukasim olarak sahada en sık karşılaştığımız, network yatırımının en somut karşılığını verdiği altı alanı sizler için derledik.",
      "İşletme İçi Ağ Altyapısı: Kurum büyüklüğü ne olursa olsun, çalışanların dosya paylaşımı, ortak uygulamalara erişim ve departmanlar arası iletişim kurabilmesi sağlam bir iç ağa bağlı. Doğru planlanmış bir altyapı, hem donanım hem yazılım tarafında ileride yaşanacak tıkanıklıkların da önüne geçiyor.",
      "Veri Merkezi Yönetimi: Büyüyen kurumlar için veri merkezinin güvenliği, sürekli erişilebilirliği ve performansı kritik önemde. Network katmanı, bu üç unsuru bir arada tutan görünmez omurga görevi görüyor.",
      "Bulut Bilişim Hizmetleri: Depolama, işlem gücü ve uygulama sunumunu buluta taşıyan işletmeler için, o hizmetlerin arkasındaki ağ altyapısı en az bulut sağlayıcısının kendisi kadar belirleyici. Gecikmesiz ve güvenli bir bağlantı olmadan bulutun getirdiği esneklik de anlamını yitiriyor.",
      "Uzaktan Erişim ve Mobilite: Saha ekipleri ya da hibrit çalışan personel için şirket kaynaklarına güvenli ve hızlı erişim artık standart bir beklenti. Network sistemleri, bu erişimi sağlayan uzaktan bağlantı ve mobil cihaz yönetimi çözümlerinin temelini oluşturuyor.",
      "Güvenlik ve İzleme: Dış tehditlerin çeşitlendiği bir dönemde, güvenlik duvarları, erişim politikaları ve sürekli izleme araçları network mimarisinin ayrılmaz bir parçası. İyi kurgulanmış bir ağ, tehdidi engellemekle kalmıyor, aynı zamanda görünür kılıyor.",
      "Video ve Ses İletişimi: Video konferans ve sesli görüşme altyapıları, ekipler arası işbirliğini kolaylaştırırken seyahat ve toplantı maliyetlerini de düşürüyor. Bu tür iletişim araçlarının kesintisiz çalışması, yine sağlam bir network omurgasına bağlı.",
      "Dukasim olarak, her işletmenin farklı bir olgunluk seviyesinden ve farklı ihtiyaçlardan geldiğini biliyoruz. Bu yüzden network çözümlerimizi hazır bir paket olarak değil, sizin mevcut altyapınızı ve büyüme hedeflerinizi analiz ederek şekillendiriyoruz. Aklınıza takılan bir konu olursa, bize ulaşmaktan çekinmeyin."
    ]
  }
];

// ---------------------------------------------------------------
// Ortak markalar, blog yazıları ve haberler artık admin panelinden
// (api/content.php üzerinden) canlı gelebiliyor. Sayfa ilk açıldığında
// yukarıdaki sabit FALLBACK dizileriyle anında render edilir; ardından
// loadLiveContent() admin panelindeki veriyi çeker ve varsa (boş
// değilse) bu değişkenlerin üzerine yazıp ilgili bölümü yeniden çizer.
// Admin panelinde henüz hiç veri yoksa (yeni kurulum), sabit içerik
// olduğu gibi görünmeye devam eder — site asla boş kalmaz.
// ---------------------------------------------------------------
let PARTNER_LOGOS = PARTNER_LOGOS_FALLBACK;
let BLOG_POSTS = BLOG_POSTS_FALLBACK;
let NEWS = [];

function escapeHtml(value) {
  if (value === null || value === undefined) return "";
  return String(value)
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#39;");
}

// ---------------------------------------------------------------
// Render solution stack cards
// ---------------------------------------------------------------
let STACK_ROWS = [];
let STACK_TOTAL = 0;
let stackIndex = 0;
let stackRingResizeObserver = null;

function renderStack() {
  const stack = document.getElementById("stack");

  STACK_ROWS = [];
  for (let i = 0; i < SOLUTIONS.length; i += 3) {
    STACK_ROWS.push(SOLUTIONS.slice(i, i + 3));
  }
  STACK_TOTAL = SOLUTIONS.length;

  const slotsHtml = STACK_ROWS.map((row, idx) => `
    <div class="stack-slot" data-index="${idx}">
      <div class="stack-row">
        ${row.map((sol, j) => stackCardHtml(sol, idx * 3 + j)).join("")}
      </div>
    </div>
  `).join("");

  stack.innerHTML = `
    <div class="stack-carousel">
      <div class="stack-ring">
        ${slotsHtml}
      </div>
      <div class="stack-nav" role="group" aria-label="Çözüm setleri arasında geçiş">
        <button type="button" class="stack-nav-btn stack-nav-prev" aria-label="Önceki set">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M6 15l6-6 6 6"/></svg>
        </button>
        <span class="stack-nav-count"><strong>1</strong><em>/${STACK_ROWS.length}</em></span>
        <button type="button" class="stack-nav-btn stack-nav-next" aria-label="Sonraki set">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>
        </button>
      </div>
    </div>
  `;

  stackIndex = 0;
  applyStackRoles();
  syncCardHeights();
  observeStackHeight();
}

function stackCardHtml(sol, i) {
  return `
    <article class="cozum" data-solution-id="${escapeHtml(sol.id)}">
      <span class="cozum-index">${String(i + 1).padStart(2, "0")} / ${STACK_TOTAL}</span>
      <div class="cozum-media">
        <img src="${sol.img}" class="gorseller" alt="${escapeHtml(sol.title)}" loading="lazy">
      </div>
      <div class="yazi">
        <h3>${escapeHtml(sol.title)}</h3>
        <p>${escapeHtml(sol.desc)}</p>
        <button type="button" class="btn button solution-detail-btn">
          Detaylı Bilgi
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </button>
      </div>
    </article>
  `;
}

// Assigns each persistent slot div a role (front / behind-top / behind-bottom)
// based on its distance from the active index. Only the "front" role is on
// top and interactive — the other two sit behind it (lower z-index, dimmed,
// mostly hidden) and animate into place whenever the ring rotates.
function applyStackRoles() {
  const slots = Array.from(document.querySelectorAll("#stack .stack-slot"));
  const total = slots.length;
  if (!total) return;

  slots.forEach((slot) => {
    const idx = Number(slot.dataset.index);
    const rel = ((idx - stackIndex) % total + total) % total;

    let role;
    if (rel === 0) role = "front";
    else if (rel === 1) role = "behind-bottom";
    else if (rel === total - 1) role = "behind-top";
    else role = "hidden";

    slot.dataset.role = role;
  });

  const counterEl = document.querySelector(".stack-nav-count strong");
  if (counterEl) counterEl.textContent = String(stackIndex + 1);
}

function rotateStack(direction) {
  const total = STACK_ROWS.length;
  if (!total) return;
  stackIndex = ((stackIndex + direction) % total + total) % total;
  applyStackRoles();
}

let stackAutoplayTimer = null;
let stackAutoplayPaused = false;

function startStackAutoplay() {
  stopStackAutoplay();
  if (reduceMotion || STACK_ROWS.length <= 1) return;
  stackAutoplayTimer = window.setInterval(() => {
    if (stackAutoplayPaused) return;
    rotateStack(1);
  }, 12000);
}

function stopStackAutoplay() {
  if (stackAutoplayTimer) {
    clearInterval(stackAutoplayTimer);
    stackAutoplayTimer = null;
  }
}

function bindStackNav() {
  const stack = document.getElementById("stack");
  if (!stack) return;
  stack.addEventListener("click", (e) => {
    if (e.target.closest(".stack-nav-prev")) {
      rotateStack(-1);
      startStackAutoplay();
    }
    if (e.target.closest(".stack-nav-next")) {
      rotateStack(1);
      startStackAutoplay();
    }
  });
  stack.addEventListener("mouseenter", () => { stackAutoplayPaused = true; });
  stack.addEventListener("mouseleave", () => { stackAutoplayPaused = false; });
}

// The ring's slots are absolutely positioned (so they can overlap/animate
// behind one another), which means the ring itself needs an explicit height
// taken from whichever slot is currently "front" — including when its detail
// panel expands. A ResizeObserver keeps that height in sync automatically.
function observeStackHeight() {
  const ring = document.querySelector("#stack .stack-ring");
  if (!ring) return;

  const slots = Array.from(ring.querySelectorAll(".stack-slot"));
  const updateHeight = () => {
    const front = ring.querySelector('.stack-slot[data-role="front"]');
    if (front) ring.style.height = `${Math.ceil(front.getBoundingClientRect().height)}px`;
  };

  // Track each slot's last known WIDTH. A resize event caused only by a
  // detail panel opening/closing changes HEIGHT, not width — and must not
  // re-trigger syncCardHeights (that would wrongly bake the expanded detail
  // panel's height into the shared height for every card on every page). A
  // real width change (viewport resize, column count change) means the
  // cards' natural content height may genuinely have changed, so re-sync.
  const lastWidths = new WeakMap();

  if (stackRingResizeObserver) stackRingResizeObserver.disconnect();
  stackRingResizeObserver = new ResizeObserver((entries) => {
    let widthChanged = false;
    entries.forEach((entry) => {
      const w = Math.round(entry.contentRect.width);
      if (lastWidths.get(entry.target) !== w) {
        widthChanged = true;
        lastWidths.set(entry.target, w);
      }
    });
    if (widthChanged) syncCardHeights();
    updateHeight();
  });
  slots.forEach((slot) => stackRingResizeObserver.observe(slot));
  updateHeight();
}

// "align-items: stretch" on .stack-row only equalizes the 3 cards WITHIN a
// single page (e.g. page 2's cards match each other), but each page is a
// separate grid, so page 1 and page 2 can still end up at different overall
// heights (e.g. a 2-line title on page 2 makes that whole page taller than
// page 1). This measures the tallest card across ALL pages — including the
// hidden ones, since stack-slots stay in-layout (opacity-hidden, not
// display:none) — and stores that single value as a CSS variable so every
// card on every page shares the exact same height.
function syncCardHeights() {
  const stack = document.getElementById("stack");
  if (!stack) return;
  const cards = Array.from(stack.querySelectorAll(".cozum"));
  if (!cards.length) return;

  cards.forEach((card) => { card.style.minHeight = ""; });
  stack.style.removeProperty("--cozum-h");

  // Measure with any open detail panel forced shut, so an accordion that
  // happens to be open at measurement time doesn't get baked into the
  // shared height applied to every card on every page.
  stack.classList.add("is-measuring");
  const maxHeight = Math.max(...cards.map((card) => card.getBoundingClientRect().height));
  stack.classList.remove("is-measuring");

  if (maxHeight > 0) {
    stack.style.setProperty("--cozum-h", `${Math.ceil(maxHeight)}px`);
  }
}

// ---------------------------------------------------------------
// Render partner logo marquee (duplicated once for seamless loop).
// Kayan şerit animasyonu matematiksel olarak listenin bir kez tekrar
// etmesini gerektirir (CSS -50% kaydırma). Az sayıda marka varken bu
// tekrar "ikiz logo" gibi görünüp bozuk hissettirdiği için, yeterli
// sayı olmadan (MIN_FOR_LOOP altında) şeridi hiç tekrarlamıyor ve
// kaydırma animasyonunu kapatıp sabit/ortalanmış gösteriyoruz.
// ---------------------------------------------------------------
const MIN_LOGOS_FOR_LOOP = 6;

function renderMarquee() {
  const track = document.getElementById("marquee-track");
  const wrapper = track ? track.closest(".marquee") : null;
  if (!track) return;

  const needsLoop = PARTNER_LOGOS.length >= MIN_LOGOS_FOR_LOOP;
  const list = needsLoop ? PARTNER_LOGOS.concat(PARTNER_LOGOS) : PARTNER_LOGOS;

  track.innerHTML = list.map(
    (p) => `<div class="marquee-item"><img src="${escapeHtml(p.src)}" alt="${escapeHtml(p.name)}" loading="lazy"></div>`
  ).join("");

  if (wrapper) {
    wrapper.classList.toggle("marquee-static", !needsLoop);
  }
}

// Bize Güvenen Kurumlar bölümündeki etiket grid'ini doldurur. Admin
// panelinde henüz hiç kurum eklenmemişse REFERENCES_FALLBACK ile aynı
// sabit listeyi gösterir.
function renderReferences() {
  const grid = document.getElementById("references-grid");
  if (!grid) return;
  grid.innerHTML = REFERENCES.map(
    (r) => `<span class="ref-chip">${escapeHtml(r.name)}</span>`
  ).join("");
}

// ---------------------------------------------------------------
// Render blog posts as pairs that stack on top of each other while
// scrolling, the same way the solutions cards do on the homepage.
// ---------------------------------------------------------------
function renderBlog() {
  const stack = document.getElementById("blog-stack");
  if (!stack) return;

  const rows = [];
  for (let i = 0; i < BLOG_POSTS.length; i += 2) {
    rows.push(BLOG_POSTS.slice(i, i + 2));
  }

  stack.innerHTML = rows.map((row, i) => `
    <div class="blog-stack-item" style="--i:${i}">
      <div class="blog-row">
        ${row.map((post) => `
          <article class="blog-card" data-post-id="${escapeHtml(post.id)}">
            <div class="blog-card-media">
              <span class="blog-card-tag">${escapeHtml(post.tag)}</span>
              <img src="${escapeHtml(post.img)}" alt="${escapeHtml(post.title)}" loading="lazy">
              ${post.video ? `
                <span class="blog-card-play" aria-hidden="true">
                  <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                </span>
              ` : ""}
            </div>
            <div class="blog-card-body">
              <span class="blog-card-read">${escapeHtml(post.readTime)}</span>
              <h3>${escapeHtml(post.title)}</h3>
              <p>${escapeHtml(post.excerpt)}</p>
              <span class="blog-card-more">
                Devamını Oku
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
              </span>
            </div>
          </article>
        `).join("")}
      </div>
    </div>
  `).join("");
}

// ---------------------------------------------------------------
// Render "Bizden Haberler" cards from admin panel data.
// ---------------------------------------------------------------
function renderNews() {
  const grid = document.getElementById("news-grid");
  if (!grid) return;

  if (!NEWS.length) {
    grid.innerHTML = `<p class="news-empty">Yakında burada haberlerimiz yer alacak.</p>`;
    return;
  }

  grid.innerHTML = NEWS.map((n) => `
    <article class="news-card">
      ${n.img ? `<img src="${escapeHtml(n.img)}" alt="${escapeHtml(n.title)}" loading="lazy">` : ""}
      <h3>${escapeHtml(n.title)}</h3>
      <p>${escapeHtml(n.excerpt || "")}</p>
    </article>
  `).join("");
}

function bindBlogCards() {
  const modalEl = document.getElementById("blog-modal");
  if (!modalEl) return;
  const modal = bootstrap.Modal.getOrCreateInstance(modalEl);

  document.querySelectorAll(".blog-card").forEach((card) => {
    card.addEventListener("click", () => {
      const post = BLOG_POSTS.find((p) => p.id === card.dataset.postId);
      if (!post) return;

      const imgEl = document.getElementById("blog-modal-img");
      const videoEl = document.getElementById("blog-modal-video");

      if (post.video) {
        videoEl.src = post.video;
        videoEl.title = post.title;
        videoEl.classList.remove("is-hidden");
        imgEl.classList.add("is-hidden");
      } else {
        videoEl.src = "";
        videoEl.classList.add("is-hidden");
        imgEl.classList.remove("is-hidden");
        imgEl.src = post.img;
        imgEl.alt = post.title;
      }

      document.getElementById("blog-modal-tag").textContent = post.tag;
      document.getElementById("blog-modal-title").textContent = post.title;
      document.getElementById("blog-modal-content").innerHTML =
        post.content.map((para) => `<p>${escapeHtml(para)}</p>`).join("");

      modal.show();
    });
  });

  modalEl.addEventListener("shown.bs.modal", () => {
    modalEl.querySelector(".blog-reader").scrollTop = 0;
    modalEl.querySelector(".modal-content").scrollTop = 0;
  });
  modalEl.addEventListener("hidden.bs.modal", () => {
    // iframe src'yi boşaltmak, modal kapanınca YouTube oynatmasını durdurur.
    document.getElementById("blog-modal-video").src = "";
  });
}

function updateBlogStack() {
  if (window.innerWidth <= 998) return;
  const rows = Array.from(document.querySelectorAll(".blog-stack-item"));

  rows.forEach((item, i) => {
    const row = item.querySelector(".blog-row");
    const next = rows[i + 1];

    if (!next) {
      row.style.transform = "";
      row.style.filter = "";
      return;
    }

    const nextTop = next.getBoundingClientRect().top;
    const raw = 1 - nextTop / window.innerHeight;
    const progress = Math.min(Math.max(raw, 0), 1);

    const scale = 1 - progress * 0.05;
    const brightness = 1 - progress * 0.28;

    row.style.transform = `scale(${scale})`;
    row.style.filter = `brightness(${brightness})`;
  });
}

function bindSolutionCards() {
  const modalEl = document.getElementById("solution-modal");
  if (!modalEl) return;
  const modal = bootstrap.Modal.getOrCreateInstance(modalEl);

  function openSolution(id) {
    const sol = SOLUTIONS.find((s) => s.id === id);
    if (!sol) return;
    document.getElementById("solution-modal-img").src = sol.img;
    document.getElementById("solution-modal-img").alt = sol.title;
    document.getElementById("solution-modal-title").textContent = sol.title;
    document.getElementById("solution-modal-content").innerHTML =
      sol.content.map((para) => `<p>${escapeHtml(para)}</p>`).join("");
    modal.show();
  }

  document.querySelectorAll(".cozum").forEach((card) => {
    card.addEventListener("click", (e) => {
      // Kart içindeki başka bir tıklanabilir eleman varsa (ileride eklenirse)
      // çakışmayı önlemek için sadece kart ve "Detaylı Bilgi" butonunu dinliyoruz.
      openSolution(card.dataset.solutionId);
    });
  });

  modalEl.addEventListener("shown.bs.modal", () => {
    modalEl.querySelector(".blog-reader").scrollTop = 0;
    modalEl.querySelector(".modal-content").scrollTop = 0;
    stackAutoplayPaused = true;
  });
  modalEl.addEventListener("hidden.bs.modal", () => {
    stackAutoplayPaused = false;
  });
}

function bindCardGlow() {
  document.querySelectorAll(".cozum").forEach((card) => {
    card.addEventListener("mousemove", (e) => {
      const rect = card.getBoundingClientRect();
      card.style.setProperty("--x", `${e.clientX - rect.left}px`);
      card.style.setProperty("--y", `${e.clientY - rect.top}px`);
    });
  });
}

let ticking = false;
function onScroll() {
  if (ticking) return;
  ticking = true;
  requestAnimationFrame(() => {
    updateBlogStack();
    ticking = false;
  });
}

function bindContactForm() {
  const form = document.getElementById("contact-form");
  const status = document.getElementById("contact-form-status");
  if (!form) return;

  const formLoadedAt = Date.now();

  const setStatus = (text, kind) => {
    status.textContent = text;
    status.classList.remove("is-success", "is-error");
    if (kind) status.classList.add(kind);
    status.classList.add("is-visible");
  };

  form.addEventListener("submit", (e) => {
    e.preventDefault();

    const name = form.name.value.trim();
    const phone = form.phone.value.trim();
    const email = form.email.value.trim();
    const message = form.message.value.trim();
    const website = form.website ? form.website.value.trim() : "";

    if (!name || !email || !message) {
      setStatus("Lütfen zorunlu alanları (Ad Soyad, E-posta, Mesaj) doldurun.", "is-error");
      return;
    }

    // İstemci tarafı ön kontrol (yalnızca kullanıcı deneyimi için).
    // Gerçek/güvenlik amaçlı doğrulama sunucuda (php/mail.php) yapılır ve
    // orada whitelist esaslıdır — burada da aynı mantık uygulanıyor: her
    // alanda YALNIZCA izin verilen karakterlere müsaade edilir, listede
    // olmayan (< > { } $ ` \ [ ] gibi) HERHANGİ bir karakter reddedilir.
    const adSoyadDeseni = /^[A-Za-zÇĞİÖŞÜçğıöşü][A-Za-zÇĞİÖŞÜçğıöşü .'-]{1,119}$/;
    const telefonDeseni = /^[0-9+()\s-]{7,20}$/;
    const epostaDeseni = /^[A-Za-z0-9.!#$%&'*+/=?^_`{|}~-]+@[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?(?:\.[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?)+$/;
    const mesajDeseni = /^[^<>{}$`\\[\]|^~]{1,5000}$/;

    if (!adSoyadDeseni.test(name)) {
      setStatus("Ad Soyad alanı yalnızca harf, boşluk, tire ve kesme işareti içerebilir.", "is-error");
      return;
    }
    if (phone && !telefonDeseni.test(phone)) {
      setStatus("Geçerli bir telefon numarası girin (yalnızca rakam, boşluk, +, ( ) ve - kullanılabilir).", "is-error");
      return;
    }
    if (!epostaDeseni.test(email)) {
      setStatus("Geçerli bir e-posta adresi girin.", "is-error");
      return;
    }
    if (!mesajDeseni.test(message)) {
      setStatus("Mesaj alanında izin verilmeyen karakterler tespit edildi (< > { } $ ` \\ [ ] gibi kod karakterleri kullanılamaz).", "is-error");
      return;
    }

    const submitBtn = form.querySelector(".contact-form-submit");
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.textContent = "Gönderiliyor...";
    }
    setStatus("Mesajınız gönderiliyor...", null);

    fetch("php/mail.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        name, phone, email, message,
        website,
        ts: formLoadedAt
      })
    })
      .then((res) => res.json().catch(() => ({ success: false })))
      .then((data) => {
        if (data.success) {
          setStatus("Mesajınız başarıyla gönderildi. En kısa sürede size dönüş yapacağız.", "is-success");
          form.reset();
        } else {
          setStatus(data.message || "Mesaj gönderilirken bir hata oluştu. Lütfen tekrar deneyin.", "is-error");
        }
      })
      .catch(() => {
        setStatus("Sunucuya ulaşılamadı. Lütfen daha sonra tekrar deneyin.", "is-error");
      })
      .finally(() => {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = "Gönder";
        }
      });
  });
}

function bindMobileNav() {
  const toggle = document.getElementById("nav-toggle-btn");
  const nav = document.getElementById("pills-tab");
  if (!toggle || !nav) return;

  const closeMenu = () => {
    nav.classList.remove("is-open");
    toggle.classList.remove("is-active");
    toggle.setAttribute("aria-expanded", "false");
    document.body.classList.remove("nav-locked");
  };

  const openMenu = () => {
    nav.classList.add("is-open");
    toggle.classList.add("is-active");
    toggle.setAttribute("aria-expanded", "true");
    document.body.classList.add("nav-locked");
  };

  toggle.addEventListener("click", () => {
    if (nav.classList.contains("is-open")) closeMenu();
    else openMenu();
  });

  nav.querySelectorAll(".nav-link").forEach((link) => {
    link.addEventListener("click", closeMenu);
  });

  window.addEventListener("resize", () => {
    if (window.innerWidth > 998) closeMenu();
  });
}

function bindNav() {
  document.addEventListener("shown.bs.tab", () => {
    window.scrollTo({ top: 0, behavior: reduceMotion ? "auto" : "smooth" });
    updateSolutionsPillVisibility();
    if (!reduceMotion) {
      updateBlogStack();
    }
  });

  document.querySelector(".logo-link").addEventListener("click", (e) => {
    e.preventDefault();
    bootstrap.Tab.getOrCreateInstance(document.querySelector("#pills-home-tab")).show();
    window.scrollTo({ top: 0, behavior: reduceMotion ? "auto" : "smooth" });
  });

  const goToSolutions = (e) => {
    if (e) e.preventDefault();
    bootstrap.Tab.getOrCreateInstance(document.querySelector("#pills-home-tab")).show();
    setTimeout(() => {
      document.getElementById("stack-intro").scrollIntoView({ behavior: reduceMotion ? "auto" : "smooth", block: "start" });
    }, 60);
  };

  document.getElementById("pills-profile-tab").addEventListener("click", goToSolutions);

  const footerAddressLink = document.getElementById("footer-address-link");
  if (footerAddressLink) {
    footerAddressLink.addEventListener("click", (e) => {
      e.preventDefault();
      bootstrap.Tab.getOrCreateInstance(document.querySelector("#pills-contact-tab")).show();
      setTimeout(() => {
        const mapEl = document.getElementById("contact-map");
        if (mapEl) {
          mapEl.scrollIntoView({ behavior: reduceMotion ? "auto" : "smooth", block: "center" });
        }
      }, 350);
    });
  }

  const heroSolutionsBtn = document.getElementById("hero-solutions-btn");
  if (heroSolutionsBtn) heroSolutionsBtn.addEventListener("click", goToSolutions);

  const footerLink = document.getElementById("footer-solutions-link");
  if (footerLink) footerLink.addEventListener("click", goToSolutions);

  const footerAboutLink = document.getElementById("footer-about-link");
  if (footerAboutLink) {
    footerAboutLink.addEventListener("click", (e) => {
      e.preventDefault();
      bootstrap.Tab.getOrCreateInstance(document.getElementById("pills-about-tab")).show();
    });
  }
  const footerContactLink = document.getElementById("footer-contact-link");
  if (footerContactLink) {
    footerContactLink.addEventListener("click", (e) => {
      e.preventDefault();
      bootstrap.Tab.getOrCreateInstance(document.getElementById("pills-contact-tab")).show();
    });
  }
  const footerBlogLink = document.getElementById("footer-blog-link");
  if (footerBlogLink) {
    footerBlogLink.addEventListener("click", (e) => {
      e.preventDefault();
      bootstrap.Tab.getOrCreateInstance(document.getElementById("pills-blog-tab")).show();
    });
  }
  const footerReachLink = document.getElementById("footer-reach-link");
  if (footerReachLink) {
    footerReachLink.addEventListener("click", (e) => {
      e.preventDefault();
      bootstrap.Tab.getOrCreateInstance(document.getElementById("pills-reach-tab")).show();
    });
  }

  const aboutMoreBtn = document.getElementById("about-more-btn");
  if (aboutMoreBtn) {
    aboutMoreBtn.addEventListener("click", () => {
      bootstrap.Tab.getOrCreateInstance(document.querySelector("#pills-about-tab")).show();
      window.scrollTo({ top: 0, behavior: reduceMotion ? "auto" : "smooth" });
    });
  }

  updateSolutionsPillVisibility();
}

function updateSolutionsPillVisibility() {
  const homePane = document.getElementById("pills-home");
  const collapse = document.getElementById("nav-solutions-collapse");
  if (!homePane || !collapse) return;
  const isHome = homePane.classList.contains("active");
  collapse.classList.toggle("is-visible", !isHome);
}

// ---------------------------------------------------------------
// Admin panelindeki verinin siteye canlı bağlanması. Sayfa önce sabit
// FALLBACK içerikle anında görünür olur; bu fonksiyon arka planda
// api/content.php'den güncel veriyi çeker ve varsa (boş değilse) ilgili
// bölümü sessizce günceller. API'ye ulaşılamazsa (sunucu/ağ hatası)
// sayfa fallback içerikle çalışmaya devam eder, hiçbir şey bozulmaz.
// ---------------------------------------------------------------
async function fetchContent(type) {
  try {
    const res = await fetch(`api/content.php?type=${type}`, { cache: "no-store" });
    if (!res.ok) return null;
    const data = await res.json();
    return Array.isArray(data) ? data : null;
  } catch (err) {
    return null;
  }
}

async function loadLiveContent() {
  const [partners, blog, news, solutions, references] = await Promise.all([
    fetchContent("partners"),
    fetchContent("blog"),
    fetchContent("news"),
    fetchContent("solutions"),
    fetchContent("references"),
  ]);

  if (partners && partners.length) {
    PARTNER_LOGOS = partners;
    renderMarquee();
  }

  if (blog && blog.length) {
    BLOG_POSTS = blog;
    renderBlog();
    bindBlogCards();
    updateBlogStack();
  }

  if (news) {
    NEWS = news;
    renderNews();
  }

  if (solutions && solutions.length) {
    SOLUTIONS = solutions;
    renderStack();
    bindSolutionCards();
    bindCardGlow();
    startStackAutoplay();
  }

  if (references && references.length) {
    REFERENCES = references;
    renderReferences();
  }
}

renderStack();
renderMarquee();
renderBlog();
renderNews();
renderReferences();
bindSolutionCards();
bindCardGlow();
bindStackNav();
startStackAutoplay();
bindNav();
bindMobileNav();
bindContactForm();
bindBlogCards();
loadLiveContent();

if (!reduceMotion) {
  window.addEventListener("scroll", onScroll, { passive: true });
  window.addEventListener("resize", () => {
    updateBlogStack();
  });
  updateBlogStack();
}
