<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ArtikelTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('artikel')->delete();
        
        \DB::table('artikel')->insert(array (
            0 => 
            array (
                'id' => 60,
                'nama' => '5 Cara Agar Brand Kamu Selalu Diingat Costumer',
                'slug' => '5-cara-agar-brand-kamu-selalu-diingat-costumer',
                'foto' => '/upload/artikel/5-cara-aga16885830720.png',
                'detail' => '<p class="MsoNormal" style="line-height: 1.2;"><img style="width: 662.1px;" data-bs-filename="cempor_disporabdg_343496243_962706214757028_629722292869468349_n.jpg" src="/upload/artikel/5-cara-aga16885830720.png"><br><p class="MsoNormal" style="line-height: 1.2;">Menciptakan kesan yang kuat dalam pikiran costumer bukanlah
tugas yang mudah, terutama di tengah persaingan bisnis yang semakin ketat saat
ini. Tapi jangan khawatir, kamu bisa menerapkan beberapa cara berikut ini untuk
memastikan brand kamu selalu di ingat oleh costumer:<p></p></p><p class="MsoNormal"><p>&nbsp;</p></p><p class="MsoListParagraphCxSpFirst" style="margin-left:18.0pt;mso-add-space:
auto;text-indent:-18.0pt;mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b>1.<span style=\'font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: "Times New Roman";\'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></b><!--[endif]--><b>Membuat Logo yang Memorable<p></p></b></p><p class="MsoListParagraphCxSpMiddle" style="margin-left:18.0pt;mso-add-space:
auto">Logo merupakan representasi visual dari brandmu.<p></p></p><p class="MsoListParagraphCxSpMiddle" style="margin-left:18.0pt;mso-add-space:
auto">Usahakan desainnya simpel dan mudah diingat.<p></p></p><p class="MsoListParagraphCxSpMiddle" style="margin-left:18.0pt;mso-add-space:
auto">Warna dan simbol yang digunakan di dalam logo juga bisa memberikan kesan
yang kuat kepada costumer.<p></p></p><p class="MsoListParagraphCxSpMiddle" style="margin-left:18.0pt;mso-add-space:
auto"><p>&nbsp;</p></p><p class="MsoListParagraphCxSpMiddle" style="margin-left:18.0pt;mso-add-space:
auto;text-indent:-18.0pt;mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b>2.<span style=\'font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: "Times New Roman";\'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></b><!--[endif]--><b>Konsistensi dalam Komunikasi Brand<p></p></b></p><p class="MsoListParagraphCxSpMiddle" style="margin-left:18.0pt;mso-add-space:
auto">Konsistensi membantu costumer mengenal dan mengingat brand kamu.<p></p></p><p class="MsoListParagraphCxSpMiddle" style="margin-left:18.0pt;mso-add-space:
auto">Terapkan tone of voice yang sama di semua platform komunikasi.<p></p></p><p class="MsoListParagraphCxSpMiddle" style="margin-left:18.0pt;mso-add-space:
auto"><p>&nbsp;</p></p><p class="MsoListParagraphCxSpMiddle" style="margin-left:18.0pt;mso-add-space:
auto;text-indent:-18.0pt;mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b>3.<span style=\'font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: "Times New Roman";\'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></b><!--[endif]--><b>Memberikan Pelayanan yang Memuaskan<p></p></b></p><p class="MsoListParagraphCxSpMiddle" style="margin-left:18.0pt;mso-add-space:
auto">Costumer akan selalu ingat brand yang memberikan mereka pengalaman
positif.<p></p></p><p class="MsoListParagraphCxSpMiddle" style="margin-left:18.0pt;mso-add-space:
auto">Respon cepat dan solusi atas masalah costumer dapat menciptakan
loyalitas.<p></p></p><p class="MsoListParagraphCxSpMiddle" style="margin-left:18.0pt;mso-add-space:
auto"><b>&nbsp;</b></p><p class="MsoListParagraphCxSpMiddle" style="margin-left:18.0pt;mso-add-space:
auto;text-indent:-18.0pt;mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b>4.<span style=\'font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: "Times New Roman";\'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></b><!--[endif]--><b>Memanfaatkan Teknologi dan Media Sosial<p></p></b></p><p class="MsoListParagraphCxSpMiddle" style="margin-left:18.0pt;mso-add-space:
auto">Teknologi dan media sosial mampu menjangkau costumer yang lebih luas.<p></p></p><p class="MsoListParagraphCxSpMiddle" style="margin-left:18.0pt;mso-add-space:
auto">Penggunaan hashtag brand, secara konsisten, dapat meningkatkan
visibilitas dan memudahkan costumer mengingat brandmu.<b><p></p></b></p><p class="MsoListParagraphCxSpMiddle" style="margin-left:18.0pt;mso-add-space:
auto"><b>&nbsp;</b></p><p class="MsoListParagraphCxSpMiddle" style="margin-left:18.0pt;mso-add-space:
auto;text-indent:-18.0pt;mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b>5.<span style=\'font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: "Times New Roman";\'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></b><!--[endif]--><b>Melakukan Kegiatan yang Memberikan
Manfaat Untuk Costumer<p></p></b></p><p class="MsoListParagraphCxSpMiddle" style="margin-left:18.0pt;mso-add-space:
auto">Ini bisa berupa seminar gratis, workshop, atau diskon produk.<p></p></p><p class="MsoListParagraphCxSpMiddle" style="margin-left:18.0pt;mso-add-space:
auto">Costumer akan mengingat brand yang memberikan mereka nilai atau
keuntungan.<p></p></p><p class="MsoListParagraphCxSpLast" style="margin-left:18.0pt;mso-add-space:auto"><b>&nbsp;</b></p><p>













































</p><p class="MsoNormal">Demikian 5 cara yang bisa kamu lakukan agar brandmu selalu
di ingat oleh costumer. Ingat, kunci utamanya adalah konsistensi dan memberikan
pengalaman positif kepada costumer. Semoga berhasil!<p></p></p></p>
',
                'excerpt' => 'Menciptakan kesan yang kuat dalam pikiran costumer bukanlah tugas yang mudah, terutama di tengah persaingan bisnis yang semakin ketat saat ini.',
                'counter' => 124,
                'date' => '2023-04-01',
                'status' => 1,
                'created_at' => '2023-07-05 18:44:43',
                'updated_at' => '2023-11-25 14:19:08',
                'user_id' => NULL,
            ),
            1 => 
            array (
                'id' => 61,
                'nama' => 'Mengatasi Malas Kerja Setelah Liburan',
                'slug' => 'mengatasi-malas-kerja-setelah-liburan',
                'foto' => '/upload/artikel/mengatasi-1688604037950.png',
                'detail' => '<p class="MsoNormal"><img style="width: 662.1px;" data-bs-filename="cempor_disporabdg_342888767_235468475757973_4491164538165366810_n.jpg" src="/upload/artikel/mengatasi-1688604037950.png"><br><p class="MsoNormal"><b>Mengatasi Malas Kerja Setelah Liburan<p></p></b></p><p class="MsoNormal">Setelah menikmati liburan yang menyenangkan, seringkali
sulit bagi kita untuk kembali ke rutinitas kerja. Rasanya energi dan semangat
kita hilang begitu saja, dan malas kerja pun muncul. Namun, jangan khawatir!
Berikut adalah beberapa tips yang dapat membantu mengatasi malas kerja setelah
liburan:<p></p></p><p class="MsoNormal"><p>&nbsp;</p></p><p class="MsoListParagraph" style="margin-left:18.0pt;mso-add-space:auto;
text-indent:-18.0pt;mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b>1.<span style=\'font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: "Times New Roman";\'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></b><!--[endif]--><b>Buat Sebuah Rencana<p></p></b></p><p class="MsoNormal" style="margin-left:18.0pt">Mulailah dengan membuat rencana
kerja yang jelas.<p></p></p><p class="MsoNormal" style="margin-left:18.0pt">Tuliskan tujuan dan tugas-tugas
yang harus diselesaikan setelah liburan.<p></p></p><p class="MsoNormal" style="margin-left:18.0pt">Memiliki rencana yang terstruktur
akan membantu mengarahkan fokus dan memotivasi diri.<p></p></p><p class="MsoListParagraphCxSpFirst" style="margin-left:18.0pt;mso-add-space:
auto"><p>&nbsp;</p></p><p class="MsoListParagraphCxSpLast" style="margin-left:18.0pt;mso-add-space:auto;
text-indent:-18.0pt;mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b>2.<span style=\'font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: "Times New Roman";\'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></b><!--[endif]--><b>Mulai Dengan Tugas Kecil<p></p></b></p><p class="MsoNormal" style="margin-left:18.0pt">Mulai dengan menyelesaikan
tugas-tugas kecil dan mudah terlebih dahulu.<p></p></p><p class="MsoNormal" style="margin-left:18.0pt">Menyelesaikan tugas-tugas kecil
dapat memberikan rasa pencapaian dan membangkitkan semangat untuk menyelesaikan
tugas yang lebih besar.<p></p></p><p class="MsoListParagraphCxSpFirst" style="margin-left:18.0pt;mso-add-space:
auto"><p>&nbsp;</p></p><p class="MsoListParagraphCxSpLast" style="margin-left:18.0pt;mso-add-space:auto;
text-indent:-18.0pt;mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b>3.<span style=\'font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: "Times New Roman";\'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></b><!--[endif]--><b>Temukan Inspirasi Baru<p></p></b></p><p class="MsoNormal" style="margin-left:18.0pt">Cari sumber inspirasi baru yang
bisa memotivasi dan menghidupkan kembali semangat kerjamu.<p></p></p><p class="MsoNormal" style="margin-left:18.0pt">Bisa melalui membaca buku
motivasi, mendengarkan podcast atau ceramah motivasi, atau mencari role model
yang bisa dijadikan inspirasi.<p></p></p><p class="MsoListParagraphCxSpFirst" style="margin-left:18.0pt;mso-add-space:
auto"><p>&nbsp;</p></p><p class="MsoListParagraphCxSpLast" style="margin-left:18.0pt;mso-add-space:auto;
text-indent:-18.0pt;mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b>4.<span style=\'font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: "Times New Roman";\'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></b><!--[endif]--><b>Jaga Keseimbangan Antar Waktu Kerja dan
Waktu Istirahat<p></p></b></p><p class="MsoNormal" style="margin-left:18.0pt">Jangan lupa pentingnya mengatur
waktu istirahat yang seimbang dengan waktu kerja.<p></p></p><p class="MsoNormal" style="margin-left:18.0pt">Istirahat yang cukup dapat
membantu menjaga energi dan motivasi kita.<p></p></p><p class="MsoNormal" style="margin-left:18.0pt"><p>&nbsp;</p></p><p class="MsoListParagraph" style="margin-left:18.0pt;mso-add-space:auto;
text-indent:-18.0pt;mso-list:l0 level1 lfo1"><!--[if !supportLists]--><b>5.<span style=\'font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-weight: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: "Times New Roman";\'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</span></b><!--[endif]--><b>Bertanya dan Melibatkan Diri<p></p></b></p><p class="MsoNormal" style="margin-left:18.0pt">Jika merasa kehilangan semangat
atau bingung dalam pekerjaanmu, jangan ragu untuk meminta bantuan atau bertanya
kepada rekan kerja atau atasan.<p></p></p><p class="MsoNormal" style="margin-left:18.0pt">Melibatkan diri dalam proyek atau
acara yang menarik juga dapat membantu menumbuhkan kembali rasa antusiasme.<p></p></p><p class="MsoNormal" style="margin-left:18.0pt"><p>&nbsp;</p></p><p>















































</p><p class="MsoNormal">Dengan menerapkan tips di atas, diharapkan kamu bisa
mengatasi perasaan malas kerja setelah liburan dan kembali semangat dalam
melakukan pekerjaan. Ingatlah bahwa setiap hari adalah kesempatan baru untuk
tumbuh dan berkembang. Selamat bekerja!<p></p></p></p>
',
                'excerpt' => 'Setelah menikmati liburan yang menyenangkan, seringkali sulit bagi kita untuk kembali ke rutinitas kerja. Rasanya energi dan semangat kita hilang begitu saja, dan malas kerja pun muncul. Namun, jangan khawatir!',
                'counter' => 73,
                'date' => '2023-05-20',
                'status' => 1,
                'created_at' => '2023-07-06 00:40:37',
                'updated_at' => '2023-11-24 21:15:47',
                'user_id' => NULL,
            ),
            2 => 
            array (
                'id' => 62,
                'nama' => '3 Cara Memilih Pasar Yang Tepat Untuk Produk Kamu',
                'slug' => '3-cara-memilih-pasar-yang-tepat-untuk-produk-kamu',
                'foto' => '/upload/artikel/3-cara-mem1688604475370.png',
            'detail' => '<p><img style="display: block; margin-left: auto; margin-right: auto;" src="/upload/artikel/3-cara-mem1688604475370.png" width="652" height="651" data-bs-filename="cempor_disporabdg_346787660_836667131441503_558342454039294948_n (1).png"><p><strong>3 Cara Memilih Pasar Yang Tepat Untuk Produk Kamu</strong></p><p>Pasar adalah segmen atau kelompok masyarakat yang menjadi target utama dari produk atau layanan yang kamu tawarkan. Memilih pasar yang tepat sangat penting untuk kesuksesan bisnis kamu. Berikut adalah beberapa cara memilih pasar yang tepat untuk produk kamu:</p><p>&nbsp;</p><p><!-- [if !supportLists]--><strong>1.&nbsp;Memahami Konsumen Potensial</strong></p><p>Pahami siapa konsumen potensial kamu, seperti yaitu usia, jenis kelamin, tempat tinggal, tingkat pendidikan, penghasilan, minat, dan kebutuhan mereka.</p><p>Dengan memahami konsumen kamu, kamu dapat menawarkan solusi dan manfaat yang sesuai dengan kebutuhan mereka.</p><p>&nbsp;</p><p><!-- [if !supportLists]--><strong>2.&nbsp;Melakukan Riset Pasar</strong></p><p>Lakukan riset pasar untuk mengetahui potensi pasar, peluang dan tantangan untuk produkmu di pasar tersebut.</p><p>Pahami tren dan pola perilaku konsumen di pasar yang kamu incar untuk membantu mengidentifikasi pasar yang tepat.</p><p>&nbsp;</p><p><!-- [if !supportLists]--><strong>3.&nbsp;Mengetahui Persaingan di Pasar</strong></p><p>Pelajari pesaing kamu di pasar yang kamu targetkan, sehingga kamu dapat memahami kelebihan dan kekurangan produkmu dibandingkan dengan produk pesaing.</p><p>Mengetahui hal ini dapat membantu memposisikan produkmu di pasar yang tepat dan mengembangkan strategi pemasaran yang efektif.</p><p>Dalam memilih pasar yang tepat, tentu saja kamu tidak ingin salah memilih dan menjual langsung ke orang yang salah serta tidak transaksi karena tidak ada yang membeli. Oleh karena itu, pahami dengan baik pasar yang kamu targetkan dan lakukan riset yang matang. Dengan begitu kamu dapat menemukan pasar yang tepat untuk produk kamu dan menerapkan strategi pemasaran yang efektif.</p><p>Semoga tips-tips di atas bermanfaat dalam memilih pasar yang tepat untuk produk kamu. Selamat mencoba dan sukses selalu!</p><p>&nbsp;</p><p>&nbsp;</p></p>
',
                'excerpt' => 'Pasar adalah segmen atau kelompok masyarakat yang menjadi target utama dari produk atau layanan yang kamu tawarkan. Memilih pasar yang tepat sangat penting untuk kesuksesan bisnis kamu.',
                'counter' => 132,
                'date' => '2023-06-22',
                'status' => 1,
                'created_at' => '2023-07-06 00:47:55',
                'updated_at' => '2023-11-29 20:40:44',
                'user_id' => 1,
            ),
            3 => 
            array (
                'id' => 63,
                'nama' => 'Por! Gen-z vs Keuangan: Ga Semua Soal ‘Gapura Aja.',
                'slug' => 'por-genz-vs-keuangan-ga-semua-soal-gapura-aja',
                'foto' => '/upload/artikel/por-genz-v16935258790.png',
                'detail' => '<p class="MsoNormal"><img src="/upload/artikel/por-genz-v16935258790.png" alt="Keluhan Gen-Z" width="1600" height="900"><p class="MsoNormal">Hi, Cemporians! Mimin mau bahas nih tentang masalah keuangan yang lagi ngetren di tengah-tengah kita sebagai&nbsp;<em>Gen-Z</em>, yang lahir antara pertengahan 1990-an sampai pertengahan 2000-an. Gak bisa dipungkiri, zaman sekarang bikin kita makin kreatif dalam hal teknologi, tapi juga bikin kita cengar-cengir pas ngomongin soal duit.</p><p class="MsoNormal"><strong>1. Bayangin Harga-Harga Naik, Gaji Tetep Alakadarnya</strong></p><p class="MsoNormal">Ini dia yang paling seger di hati. Harga barang naik terus, tapi gaji kek gak ikutan naik. Emang, hidup ini bukan cuma soal duit, tapi duit tetep penting buat bayar tagihan, makan enak sekali-sekali, atau beli sesuatu yang kita pengen. Akhirnya kita kewalahan deh karena kadang ada hal yang harus kita keep dulu biar bisa tetep hidup di zaman ini.</p><p class="MsoNormal"><strong>2. Mahalnya Harga Rumah, Mending Sewa aja?</strong></p><p class="MsoNormal">Dulu, ortu mungkin bisa beli rumah pas umur segini. Tapi zaman sekarang, harga rumah melambung tinggi kayak pesawat ulang alik. Belum lagi urusan cicilan, bunga bank, pokoknya ribet. Jadi, banyak dari kita yang lebih milih nyewa. Tapi sewa juga bukan urusan gampang, kan? Ada aja kenaikan harga tiap tahun, bikin kepala pusing.</p><p class="MsoNormal"><strong>3. Investasi? Apa Itu?</strong></p><p class="MsoNormal">Ngomongin investasi, kadang kayak bahasa alien. Padahal, investasi itu kayak nabung buat masa depan, tapi lebih canggih. Sayangnya, gak banyak yang ngajarin kita soal ini pas di sekolah. Jadi, kadang-kadang mikir, "Ah, investasi buat orang-orang mapan." Padahal, kenyataannya investasi bisa bantu kita punya duit lebih di kemudian hari.</p><p class="MsoNormal"><strong>4. Hutang Kecil-Kecilan Sampai Numpuk</strong></p><p class="MsoNormal">Kredit HP, kredit motor, kredit ini-itu. Dulu kelihatan kecil-kecil aja, eh, ternyata kalo diitung-uangin udah lumayan gede. Terus kadang kita suka diiming-imingi diskon atau promo yang akhirnya bikin kita jatuh ke lubang hutang. Penting banget buat belajar soal utang dan ngatur keuangan biar kita gak jadi korban iklan-iklan manis. Apalagi sekarang ada yang namanya "<em>paylater</em>". [Mimin menangis di pojokan].</p><p class="MsoNormal"><strong>5. Si Hemat Ketemu Si Gengsi</strong></p><p class="MsoNormal">Di media sosial, sering banget kita liat temen-temen yang keliatannya hidupnya mewah terus. Jalan-jalan ke Ubud, Snorkeling di Rajaampat, nge-<em>cafe</em> di Perancis, atau nyobain nasi campurnya Korea alias bibimbap di negara asalnya. Pokoknya wah banget. Nah, kadang karena gengsi, kita jadi <em>FOMO</em> kan ya, padahal dompet gak se-sangar itu. Ini dia yang namanya tekanan sosial, yang bisa bikin kita lupa diri dalam hal pengeluaran.</p><p class="MsoNormal">Jadi, Gen Z, keuangan memang bukan hal yang gampang buat kita atur. Tapi, bukan berarti kita gak bisa ngelakuin apa-apa. Kita bisa belajar soal nabung, investasi, dan cara ngatur duit yang bener. Gak perlu malu buat minta saran orang yang lebih berpengalaman, kayak orangtua atau kakak-kakak. Intinya, jangan biarin masalah keuangan bikin hidup kita jadi kacau. Kita bisa kok menghadapinya dengan bijak!</p><p>--Alek</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p></p>
',
                'excerpt' => 'Hidup di zaman sekarang memang serba canggih dan dipermudah. Tapi bukan berarti ga ada tantangannya. Salaha satunya masalah Gen-Z yang sedang berjuang dengan keuangan di zamannya sendiri.',
                'counter' => 81,
                'date' => '2023-09-01',
                'status' => 1,
                'created_at' => '2023-09-01 01:28:45',
                'updated_at' => '2023-11-24 21:15:06',
                'user_id' => NULL,
            ),
            4 => 
            array (
                'id' => 64,
                'nama' => 'Por! Gaya Hidup Boros? Tenang, Ini Cara Nabung buat Kamu yang Boros!',
                'slug' => 'por-gaya-hidup-boros-tenang-ini-cara-nabung-buat-kamu-yang-boros',
                'foto' => '',
                'detail' => '<p class="MsoNormal">Halo,&nbsp;<em>Cemporians!</em> Sering dibilang boros? Gak usah khawatir, meskipun sering keluar uang buat hal-hal yang menyenangkan, tetap ada cara buat kita bisa nabung. Yuk, simak tips-tips simpel berikut buat kamu yang suka boros tapi juga pengen punya tabungan yang lumayan!<p class="MsoNormal"><strong>1. Buat Budget atau Anggaran Harian/Mingguan</strong></p><p class="MsoNormal">Jangan takut buat ngontrol pengeluaranmu. Pertama-tama, coba buat budget harian atau mingguan. Tulis semua pengeluaran yang kamu perkirakan, mulai dari transportasi, makan, hiburan, sampai belanja barang kecil. Nah, setelah itu, coba patuhi budget yang udah kamu buat. Ini bisa bantu kamu lebih aware soal duit yang keluar.</p><p class="MsoNormal"><strong>2. Pisahkan Antara Kebutuhan dan Keinginan</strong></p><p class="MsoNormal">Ini dia yang sering bikin kita jeblos ke dalam pengeluaran yang gak perlu. Sebelum beli sesuatu, tanyain dulu, "Apakah ini beneran butuh, atau cuma pengen?" Kalau emang bukan kebutuhan mendesak, coba tahan diri sejenak. Duitnya bisa dialokasikan buat nabung gasih?</p><p class="MsoNormal"><strong>3. 50-30-20: Atur Porsi Pengeluaran</strong></p><p class="MsoNormal">Nah, ada trik 50-30-20 yang bisa kamu coba. 50% dari penghasilan buat kebutuhan pokok kayak makan, tempat tinggal, dan transportasi. 30% buat hiburan dan gaya hidup, seperti nongkrong atau beli baju. Sisanya, 20%, langsung masuk tabungan. Gak perlu banyak mikir, cukup otomatiskan aja. Kamu bisa atur-atur juga kalua ternyata 50% ga cukup, kok!</p><p class="MsoNormal"><strong>4. Tabung Dulu Baru Keluar</strong></p><p class="MsoNormal">Ini trik klasik tapi manjur. Tiap kali kamu dapet gaji atau duit tambahan, sebelum kamu keluarin untuk apa pun, langsung tabung dulu. Bisa bikin rekening khusus buat tabungan atau pake aplikasi yang otomatis transfer uang ke rekening tabungan setiap bulan. Dijamin, kamu gak bakal kelupaan nabung lagi. Jadi ga usah nunggu nyisa dulu. Ntar abis uangnya :&rdquo;</p><p class="MsoNormal"><strong>5. Cari Alternatif yang Lebih Hemat</strong></p><p class="MsoNormal">Pengen jalan-jalan? Coba cari alternatif yang lebih hemat, kayak piknik di taman atau nonton film di rumah. Gak harus selalu mahal buat seru-seruan. Dan kalau suka kumpulin barang, coba deh cari barang bekas yang masih bagus. Selain unik, harganya juga lebih terjangkau.</p><p class="MsoNormal"><strong>6. Bayar Utang, Jangan Ditumpuk</strong></p><p class="MsoNormal">Kalau kamu punya utang, sebisa mungkin bayar secepatnya. Bunga utang bisa nambah beban pengeluaranmu. Jadi, daripada bayar bunga, mending duitnya kamu pakai buat nabung.</p><p class="MsoNormal"><strong>7. Hindari Gaya Hidup Pamer di Sosial Media</strong></p><p class="MsoNormal">Buat apa pamer hidup mewah di media sosial kalo akhirnya kamu yang stres sendiri karena ngabisin banyak uang? Hindari rasas <em>FOMO </em>yang bikin kamu pengen keliatan keren di mata orang lain. Keren itu bukan cuma dari barang atau tempat, tapi juga dari bagaimana kita bisa mengatur keuangan dengan bijak.</p><p class="MsoNormal">Nah, buat kamu yang doyan boros, gak ada kata terlambat buat mulai nabung. Coba tips-tips di atas satu per satu dan lihat perubahan yang terjadi. Ingat, nabung itu bukan soal besar atau kecilnya jumlah, tapi lebih ke kebiasaan dan konsistensinya. Selamat menabung!</p><p>&nbsp;</p><p>--Alek</p></p>
',
                'excerpt' => 'Menabung adalah hal yang cukup sulit bagi di boros. Kata siapa? Ada beberapa tips yang dapat membantu Cemporians agar bisa menabung.',
                'counter' => 1,
                'date' => '2023-01-09',
                'status' => 0,
                'created_at' => '2023-09-01 01:31:54',
                'updated_at' => '2023-09-01 06:05:52',
                'user_id' => NULL,
            ),
            5 => 
            array (
                'id' => 65,
                'nama' => 'Ingin berwirausaha namun rasanya begitu malas? Anda perlu 7 sudut pandang ini!',
                'slug' => 'ingin-berwirausaha-namun-rasanya-begitu-malas-anda-perlu-7-sudut-pandang-ini',
                'foto' => '',
                'detail' => '<p class="MsoNormal" style="text-align: justify;"><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">Pernah</span><span style="font-size: 12.0pt; line-height: 107%;"> ga, <em>Cemporians</em> ke</span><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">pepet uang dan terbesit dalam hati sebuah keinginan untuk berwirausaha namun dipenuhi kebingungan? Mempertanyakan diri harus mulai dari mana, karena mendengar topik wirausaha rasanya begitu </span><span style="font-size: 12.0pt; line-height: 107%;">ogah</span><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">. Mungkin dari </span><em><span style="font-size: 12.0pt; line-height: 107%;">Cemporians</span></em><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;"> ada yang masih skeptis mengenai topik kewirausahaan ini, bahkan mendengarnya</span><span lang="IN" style="font-size: 12.0pt; line-height: 107%;"> </span><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">pun malah jadi bete seharian. </span><span style="font-size: 12.0pt; line-height: 107%;">Wkwkwkwk.</span><p class="MsoNormal" style="text-align: justify;"><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">Tidak usah bingung ataupun takut, mimin akan memberikan sediikit sudut pandang yang mungkin bisa bantu melihat topik ini dari kacamata yang lebih realistis.</span></p><p class="MsoNormal" style="text-align: justify;"><strong><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">1. Langkah kecil pertama.</span></strong></p><p class="MsoNormal" style="text-align: justify;"><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">Kerapkali ketakutan terbesar kita dalam berirausaha adalah dari ketidakpastian. Banyak hal yang meragukan yang ternyata adalah hal penting yang harus </span><em><span style="font-size: 12.0pt; line-height: 107%;">Cemporians</span></em><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;"> lakukan untuk memulai langkah kecil. <em>Cemporians</em> bisa mencari motivasi berwirausaha. Mau cari tau soal pengalaman pengusaha lain, membaca buku, ikut seminar, dan yup, </span><em><span style="font-size: 12.0pt; line-height: 107%;">Cemporians</span></em><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;"> membaca artikel ini pun bisa menjadi langkah pertama ketika Cemporians ingin memulai hal kecil ini. </span><span style="font-size: 12.0pt; line-height: 107%;">Mimin</span><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;"> doain semoga </span><em><span style="font-size: 12.0pt; line-height: 107%;">Cemporians</span></em><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;"> bisa ke langkah selanjutnya.</span></p><p class="MsoNormal" style="text-align: justify;"><strong><span style="font-size: 12.0pt; line-height: 107%;">2. </span><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">Belajar dari kegagalan.</span></strong></p><p class="MsoNormal" style="text-align: justify;"><em><span style="font-size: 12.0pt; line-height: 107%;">Cemporians</span></em><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">, ketahuilah jika kegagalan adalah bagian dari kehidupan. Seperti kita gagal mas</span><span style="font-size: 12.0pt; line-height: 107%;">ak</span><span style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;"> </span><span style="font-size: 12.0pt; line-height: 107%;">mie </span><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">yang ternyata terlalu beukah atau</span><span style="font-size: 12.0pt; line-height: 107%;"> malah</span><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;"> jatuh ke wastafel, gagal mendapatkan war tiket </span><em><span style="font-size: 12.0pt; line-height: 107%;">C</span></em><em><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">oldplay</span></em><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">, atau seriusnya mungkin gagal mendapatkan PTN yang diinginkan. <em>Chill bro,</em> kegagalan itu adalah sebuah tahap menuju kesuksesan. Jadikanlah kegagalan sebagai bagian dari pertumbuhan kewirausahaan</span><span style="font-size: 12.0pt; line-height: 107%;"> bagi<em> Cemporians!</em></span></p><p class="MsoNormal" style="text-align: justify;"><strong><span style="font-size: 12.0pt; line-height: 107%;">3. </span><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">Pencarian Passion</span></strong></p><p class="MsoNormal" style="text-align: justify;"><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">Daripada memandang sebagai &ldquo;omong kosong&rdquo;, cobalah untuk melihat kewirausahaan sebagai peluang dalam mengejar passion atau minat pribadi </span><em><span style="font-size: 12.0pt; line-height: 107%;">Cemporians</span></em><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">. Ketika sudah punya semangat dan</span><span lang="IN" style="font-size: 12.0pt; line-height: 107%;"> </span><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">minat yang tinggi terhadap apa yang ingin </span><em><span style="font-size: 12.0pt; line-height: 107%;">Cemporians</span></em><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;"> lakukan, </span><span style="font-size: 12.0pt; line-height: 107%;">semuanya akan lebih mudah ketika </span><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">mengatasi rintangan. Kalau udah klop semuanya akan mengalir dan enjoy menghadapi apapun.</span></p><p class="MsoNormal" style="text-align: justify;"><strong><span style="font-size: 12.0pt; line-height: 107%;">4. </span><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">Belajar dan berkembang</span></strong></p><p class="MsoNormal" style="text-align: justify;"><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">Mungkin ada kalimat mengenai &ldquo;tidak ada yang terlahir sebagai penggusaha sukses&rdquo; meskipun ada saja yang dapat warisan saham ataupun meneruskan usaha papah. Tapi percayalah </span><em><span style="font-size: 12.0pt; line-height: 107%;">Cemporians</span></em><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">, dalam berwirausaha<span style="mso-spacerun: yes;">&nbsp; </span>ini terdapat perjalanan yang melibatkan </span><span style="font-size: 12.0pt; line-height: 107%;">belajar </span><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">terus menerus dan pengembangan diri. Jika sudah ada hal-hal yang sulit untuk dipecahkan, mungkin saatnya </span><span style="font-size: 12.0pt; line-height: 107%;">Cemporians</span><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;"> memulai perjalanan tersebut.</span></p><p class="MsoNormal" style="text-align: justify;"><strong><span style="font-size: 12.0pt; line-height: 107%;">5. </span><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">Mentor dan dukungan.</span></strong></p><p class="MsoNormal" style="text-align: justify;"><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">Mencari mentor atau bergabung dengan komunitas kewirausahaan dapat memberikan panduan dan dukungan yang sangat berharga. Ada banyak orang yang<span style="mso-spacerun: yes;">&nbsp; </span>bersedia memberikan berbagi pengetahuan dan pengalaman mereka</span><span style="font-size: 12.0pt; line-height: 107%;">.</span></p><p class="MsoNormal" style="text-align: justify;"><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">Untungnya </span><em><span style="font-size: 12.0pt; line-height: 107%;">Cemporians</span></em><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;"> membaca artikel ini, </span><span style="font-size: 12.0pt; line-height: 107%;">mimin</span><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;"> ingin memberikan bocoran bahwa ada loh wadah untuk </span><em><span style="font-size: 12.0pt; line-height: 107%;">Cemporians</span></em><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;"> yang masih pemuda-pemudi ini agar bisa menjadi wirausaha muda. Ya, dengan </span><em><span style="font-size: 12.0pt; line-height: 107%;">Cemporians</span></em><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;"> mengikuti pelatihan yang diselenggarakan oleh CEMPOR Dispora Kota Bandung, </span><em><span style="font-size: 12.0pt; line-height: 107%;">Cemporians </span></em><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">bisa menambah relasi dan bertemu dengan mentor-mentor yang bersedia membagikan ilmunya secara gratis.</span></p><p class="MsoNormal" style="text-align: justify;"><strong><span style="font-size: 12.0pt; line-height: 107%;">6. </span><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">Mengatasi Ketakutan.</span></strong></p><p class="MsoNormal" style="text-align: justify;"><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">Ini adalah hal yang cukup penting. <em>Cemporians</em> coba cari tahu apa yang bikin </span><em><span style="font-size: 12.0pt; line-height: 107%;">Cemporians</span></em><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;"> takut. Kegagalan, ketidak pastian atau tanggung jawab yang lebih besar? Pahamilah ketakutan <em>Cemporians</em> agar <em>Cemporians </em>bisa bekerja lebih b</span><span style="font-size: 12.0pt; line-height: 107%;">a</span><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">ik dengan mengatasi ketakutan itu. Tantang semua fikiran negatif dan bicaralah pada diri sendiri dengan cara yang mendorong dan positif. <em>Cemporians </em>juga<span style="mso-spacerun: yes;">&nbsp; </span>bisa memvisualisasikan kesuksesan dan merencanakan <em style="mso-bidi-font-style: normal;">planning bus</em></span><em style="mso-bidi-font-style: normal;"><span style="font-size: 12.0pt; line-height: 107%;">i</span></em><em style="mso-bidi-font-style: normal;"><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">n</span></em><em style="mso-bidi-font-style: normal;"><span style="font-size: 12.0pt; line-height: 107%;">ess</span></em><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;"> yang mantap.</span></p><p class="MsoNormal" style="text-align: justify;"><strong><span style="font-size: 12.0pt; line-height: 107%;">7. </span><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">Pendekatan Berbeda</span></strong></p><p class="MsoNormal" style="text-align: justify;"><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">Kewirausahaan tidak selalu harus berarti memulai bisnis dari nol. <em>Cemporians</em> juga bisa mencari peluang di dalam perusahaan atau organisasi yang ada, seperti menjadi bagian dari tim inovasi atau mengembangkan proyek baru.</span></p><p class="MsoNormal" style="text-align: justify;"><span style="font-size: 12.0pt; line-height: 107%;">Me</span><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">mang kadang-kadang rasa</span><span style="font-size: 12.0pt; line-height: 107%;">nya agak "hah?" Ketika k</span><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">ita </span><span style="font-size: 12.0pt; line-height: 107%;">mendengarkan</span><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;"> yang namanya kewirausahaan. Kayaknya lebih pas buat para \'orang besar\' atau gimana gitu, kan? Tapi tenang aja, <em>Cemporians</em> gak sendirian dalam perasaan skeptis ini, terutama ketika kita hadapin hal-hal baru yang agak asing.</span></p><p class="MsoNormal" style="text-align: justify;"><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">Tapi </span><span style="font-size: 12.0pt; line-height: 107%;">apakah <em>Cemporians</em> tahu, </span><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;"><span style="mso-spacerun: yes;">&nbsp;</span>Si &ldquo;rasa skeptis&rdquo; itu juga bisa ada peluang untuk </span><em><span style="font-size: 12.0pt; line-height: 107%;">Cemporians</span></em><em><span style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;"> </span></em><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">berkembang dan belajar. Coba deh ngasih diri </span><em><span style="font-size: 12.0pt; line-height: 107%;">Cemporians</span></em><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;"> waktu buat ngerti lebih banyak tentang kewirausahaan ini. Barangkali siapa tau, </span><em><span style="font-size: 12.0pt; line-height: 107%;">Cemporians</span></em><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;"> coba hal-hal kecil dulu, <em>step by step</em>, buat masukin diri </span><em><span style="font-size: 12.0pt; line-height: 107%;">Cemporians</span></em><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;"> ke dalam dunia yang baru ini.</span></p><p class="MsoNormal" style="text-align: justify;"><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">Tapi ga masalah juga kalau setelah dipikir-pikir, kewirausahaan nggak terlalu ngejreng buat </span><em><span style="font-size: 12.0pt; line-height: 107%;">Cemporians</span></em><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;">. Setiap orang kan punya jalannya masing-masing, dan yang paling penting tuh </span><em><span style="font-size: 12.0pt; line-height: 107%;">Cemporians</span></em><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;"> eksplorasi peluang yang ada, entah itu yang familiar atau yang agak aneh. Nggak ada salahnya </span><em><span style="font-size: 12.0pt; line-height: 107%;">Cemporians</span></em><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;"> ngejar apa yang dipengen, siapa tau dari situ nemu pencerahan baru yang nggak terduga dan ngisi hidup </span><em><span style="font-size: 12.0pt; line-height: 107%;">Cemporians</span></em><span lang="IN" style="font-size: 12.0pt; line-height: 107%; mso-ansi-language: IN;"> dengan lebih banyak makna.</span></p><p class="MsoNormal">--Alek</p><p>&nbsp;</p><p>&nbsp;</p></p>
',
                'excerpt' => 'Bagi beberapa orang untuk memulai sebuah wirausaha tidaklah mudah. Banyak hal yang membuatnya bertanya-tanya. Terdapat beberapa tips di artikel ini yang dapat membantumu untuk memulai wirausaha.',
                'counter' => 3,
                'date' => '2023-08-08',
                'status' => 0,
                'created_at' => '2023-09-01 01:58:00',
                'updated_at' => '2023-09-01 06:04:14',
                'user_id' => NULL,
            ),
            6 => 
            array (
                'id' => 66,
                'nama' => 'Melihat Dunia Sepatu dengan Lensa Kamera di Bandung.',
                'slug' => 'melihat-dunia-sepatu-dengan-lensa-kamera-di-bandung',
                'foto' => '',
            'detail' => '<p class="MsoNormal" style="text-align: justify;"><span lang="IN" style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun; mso-ansi-language: IN;">Bandung dengan segala ke-<em>aestethic</em>-an nya menyuguhkan pemandangan yang sejuk dan teduh. <em>Cafe-cafe</em> di segala penjurunya dan taman-taman bermain kerapkali kita jumpai di sana. Apalagi rasanya kurang banget kalau kita tidak pergi ke jalan braga.</span><p class="MsoNormal" style="text-align: justify;"><span lang="IN" style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun; mso-ansi-language: IN;">Namun tahukah </span><em><span style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun;">Cemporians</span></em><span lang="IN" style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun; mso-ansi-language: IN;">, jika ada tempat yang begitu unik dan berbeda dengan wilayah </span><span style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun;">Bandung </span><span lang="IN" style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun; mso-ansi-language: IN;">lain? Tak jauh d</span><span style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun;">ari</span><span lang="IN" style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun; mso-ansi-language: IN;"> terminal </span><span style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun;">Leuwip</span><span lang="IN" style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun; mso-ansi-language: IN;">anjang sana terdapat spot yang terkenal dengan sepatu-sepatunya. Rasanya warga </span><span style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun;">Bandung </span><span lang="IN" style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun; mso-ansi-language: IN;">sudah tidak asing lagi setelah mendengar kata &ldquo;sepatu&rdquo;. <em>Yup</em>, Cibaduyut, surganya sepatu di </span><span style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun;">Bandung</span><span lang="IN" style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun; mso-ansi-language: IN;">.</span></p><p class="MsoNormal" style="text-align: justify;"><span lang="IN" style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun; mso-ansi-language: IN;">Juli tanggal 27, </span><span style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun;">ke-50</span><span style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun; mso-ansi-language: IN;"> </span><span style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun;">a</span><span lang="IN" style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun; mso-ansi-language: IN;">nak pelatihan fotografi dari CEMPOR mengunjungi wisata sepatu ini. Meskipun mereka masih dalam tahap pembelajaran, antusiasme dan semangat untuk mengasah keterampilan fotografi mereka begitu terasa. Kunjungan ini bukan hanya tentang mencari momen indah untuk diabadikan, tetapi juga tentang menggali keberagaman dan kreativitas yang ada di Cibaduyut. </span></p><p class="MsoNormal" style="text-align: justify;"><span lang="IN" style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun; mso-ansi-language: IN;">JEPRET! <em>FLASH!</em> Begitulah anak-anak ini memotret semua tentang sepatu. Bahan mentah, setiap tahap pembuatan hingga barang yang jadi mereka bidik dengan pelukis cahaya itu. Ada yang mengartikannya sebagai </span><span style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun;">"K</span><span lang="IN" style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun; mso-ansi-language: IN;">erja keras sang pengrajin sepatu</span><span style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun;">"</span><span lang="IN" style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun; mso-ansi-language: IN;">, </span><span style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun;">"C</span><span lang="IN" style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun; mso-ansi-language: IN;">erita dibalik alas kaki</span><span style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun;">"</span><span lang="IN" style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun; mso-ansi-language: IN;"> dan masih banyak lagi.</span></p><p class="MsoNormal" style="text-align: justify;"><span lang="IN" style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun; mso-ansi-language: IN;">Bukan hanya sepatu saja yang berjej</span><span style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun;">e</span><span lang="IN" style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun; mso-ansi-language: IN;">ran sepanjang jalan, tapi ada juga tas kulit dan barang fashion lainnya yang bisa memanjakkan mat</span><span style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun;">e. </span><span lang="IN" style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun; mso-ansi-language: IN;">Kualitasnya sudah tidak diragukan lagi, bahkan ada beberapa brand lokal yang produksinya di sana, lho! Salah</span><span lang="IN" style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun;"> </span><span lang="IN" style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun; mso-ansi-language: IN;">satunya adalah <em>Chekas</em> yang tak disangka pernah diperagain oleh salah satu peserta pelatihan fotografi tersebut yaitu kak L</span><span style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun;">audi</span><span lang="IN" style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun; mso-ansi-language: IN;">. Ia sangat terkejut, bahagia sekaligus bangga karena apa yang pernah dia pakai ternyata bisa dilihat proses pembuatannya di depan mata.</span></p><p class="MsoNormal" style="text-align: justify;"><span lang="IN" style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun; mso-ansi-language: IN;">Dunia begitu sempit, namun di tengah kesempitan itu selalu saja ada kejutan. Tak disangka jika Cibaduyut memiliki sisi yang lebih dalam dan penuh makna lagi<span style="mso-spacerun: yes;">&nbsp; </span>dalam lagi dalam hal wisata religi. Melalui kunjungan ke makam-makam ini, para pengunjung dapat mengalami pengalaman yang mengajarkan tentang nilai-nilai sejarah dan spiritual dalam konteks yang unik. </span></p><p class="MsoNormal" style="text-align: justify;"><span lang="IN" style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun; mso-ansi-language: IN;">Salah satu makam yang dikunjungi ialah makam KH. Raden Muhammad Zarkasyi (Mama Eyang Cibaduyut). Suasana yang begitu menenangkan dan teduh menyelimuti makam ini. Anak-anak<span style="mso-spacerun: yes;">&nbsp; </span>mengabadikan moment tersebut. Sudah sepatutnya tempat yang jarang terekspos ini dikenal lebih oleh lebih banyak orang.</span></p><p class="MsoNormal" style="text-align: justify;"><span lang="IN" style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun; mso-ansi-language: IN;">Bagi anak-anak ini, kunjungan ke Cibaduyut bukan hanya tentang mengasah keterampilan fotografi mereka. Ini adalah perjalanan untuk mengeksplorasi kreativitas, melihat dunia melalui lensa yang berbeda, dan merasakan kehidupan di luar kelas pelatihan. Dengan semangat dan tekad yang tinggi, mereka berusaha untuk mengabadikan keunikan dan keindahan Cibaduyut, serta menyampaikannya kepada dunia melalui karya-karya fotografi yang mereka hasilkan.</span></p><p class="MsoNormal" style="text-align: justify;"><span lang="IN" style="font-size: 12.0pt; mso-bidi-font-size: 11.0pt; line-height: 107%; mso-ascii-font-family: Calibri; mso-fareast-font-family: \'Times New Roman\'; mso-hansi-font-family: Calibri; mso-bidi-font-family: SimSun; mso-ansi-language: IN;">Sebagai hasil dari perjalanan ini, kita mungkin akan melihat sekumpulan foto-foto yang menggambarkan pesona Cibaduyut dengan sudut pandang yang unik dan segar. Siapa tahu, beberapa dari foto-foto ini bahkan bisa menjadi inspirasi bagi fotografer-fotografer masa depan yang ingin mengeksplorasi keindahan dalam hal-hal sederhana. Dari kisah ini, kita belajar bahwa setiap tempat memiliki cerita yang menunggu untuk diabadikan, dan melalui fotografi, cerita-cerita ini dapat diungkapkan dengan indah.</span></p><p>&nbsp;</p><p>--Alek</p></p>
',
                'excerpt' => 'Cibaduyut adalah salah stu tempat paling unik di Bandung. Ini adalah spot yang tepat untuk anak fotografi untuk memotret dunia sepatu ini.',
                'counter' => 0,
                'date' => '2023-08-08',
                'status' => 0,
                'created_at' => '2023-09-01 02:07:46',
                'updated_at' => '2023-09-01 06:04:39',
                'user_id' => NULL,
            ),
            7 => 
            array (
                'id' => 67,
                'nama' => 'Por! AIDA bukan hanya soal bumbu bubuk, tapi bisa jadi MAREKTING!',
                'slug' => 'por-aida-bukan-hanya-soal-bumbu-bubuk-tapi-bisa-jadi-marekting',
                'foto' => '',
            'detail' => '<p class="MsoNormal">Pernah nggak&nbsp;<em>Cemporians</em> merasa penasaran kenapa iklan bisa bikin <em>Cemporians</em> tertarik dan akhirnya membeli sesuatu? Nah, ada hal menarik yang bisa jadi jawabannya, yaitu konsep AIDA. Aida yang mimin maksud bukanh bumbu bubuk yaa wkwkwk. Jadi, mari kita jelajahi konsep ini dengan bahasa yang gak ribet.<p class="MsoNormal"><strong>1. Tertarik (Attention):</strong></p><p class="MsoNormal"><em>Cemporians</em> lagi scroll media sosial atau nonton TV, tiba-tiba ada sesuatu yang bikin mata <em>Cemporians</em> berhenti. Itu yang namanya tahap "tertarik." Biasanya ada gambar atau kata-kata yang bikin <em>Cemporians</em> pengen tahu lebih banyak.</p><p class="MsoNormal"><strong>2. Penasaran (Interest):</strong></p><p class="MsoNormal">Begitu <em>Cemporians</em> tertarik, otak <em>Cemporians</em> langsung bertanya-tanya, "Ini tentang apa ya?" Ini tahap "penasaran." Iklan harus jelasin lebih banyak, biar <em>Cemporians</em> tahu apa yang mereka tawarkan dan kenapa itu menarik.</p><p class="MsoNormal"><strong>3. Pengen (Desire):</strong></p><p class="MsoNormal">Setelah tahu lebih banyak, <em>Cemporians</em> mulai merasa, "Hmm, sebenernya aku butuh ini!" Ini disebut "pengen." Iklan harus tunjukin bagaimana produk ini bisa bikin hidup <em>Cemporians</em> lebih baik atau menyenangkan.</p><p class="MsoNormal"><strong>4. Langsung Aksi (Action):</strong></p><p class="MsoNormal">Nah, tahap terakhir ini yang paling krusial. Setelah <em>Cemporians</em> pengen, iklan harus langsung ajak <em>Cemporians</em> bertindak. Bisa beli, daftar, atau lakuin hal lain yang diminta iklan.</p><p class="MsoNormal">Jadi, AIDA ini kayak perjalanan dari <em>Cemporians</em> lihat iklan sampe <em>Cemporians</em> akhirnya ngambil tindakan. Sekarang, setiap <em>Cemporians</em> lihat iklan, coba deh pikirin, "Udah ngelewatin tahap mana ya aku?" Itu bisa bantu <em>Cemporians</em> lebih paham cara iklan bekerja dan gimana mereka \'ajak\' <em>Cemporians</em>. Jangan lupa terapin ke bisnis yang bakal&nbsp;<em>Cemporians&nbsp;</em>bangun! &eth;&#159;&#152;&#138;</p><p>&nbsp;</p><p>--Alek</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p></p>
',
                'excerpt' => 'Marketing merupakan hal yang sangat penting dalam berbisnis. Salah satu teknik marketing yang bisa Cemporians lakukan adalah teknik AIDA. Yuk, simak di artikel berikut!',
                'counter' => 1,
                'date' => '2023-09-02',
                'status' => 0,
                'created_at' => '2023-09-01 02:21:12',
                'updated_at' => '2023-09-27 16:04:19',
                'user_id' => NULL,
            ),
            8 => 
            array (
                'id' => 68,
                'nama' => 'Por! Bersaing Sehat di Dunia Kewirausahaan, yuk simak!',
                'slug' => 'por-bersaing-sehat-di-dunia-kewirausahaan-yuk-simak',
                'foto' => '',
                'detail' => '<p>Hai, <em>Cemporians</em>! Siapa di antara kita yang nggak pengen sukses dalam berwirausaha? Tapi ingat, dalam dunia bisnis, bersaing itu nggak perlu bikin pusing atau saling menjatuhkan. Ayo, kita bahas gimana caranya bisa bersaing dengan caranya yang positif dan bikin dunia wirausaha makin seru!<p>Pertama, kenali potensimu. Jangan ngelihat ke kiri kanan terus mikirin apa yang dilakuin kompetitormu. Fokuslah pada keunikan dan kekuatanmu. Tahu nggak? Setiap orang punya cerita dan bakat yang beda. Jadilah ahli dalam bidangmu dan jadikan itu sebagai senjatamu.</p><p>Kedua, jangan takut berteman dengan \'musuhmu\'. Musuh-musuhmu bisa jadi mitramu juga, lho! Kamu bisa belajar banyak dari mereka, saling bertukar pengalaman, atau bahkan bekerja sama dalam proyek tertentu. Ingat, kewirausahaan bukan tentang siapa yang menang, tapi tentang menciptakan ekosistem yang saling mendukung.</p><p>Terakhir, jangan ragu buat tampil beda. Pasar bisnis itu luas, dan ada banyak cara buat kamu berdiri di tengah keramaian. Cari jalan unik yang sesuai dengan jati diri bisnismu. Kalau kamu ngikutin tren terus-terusan, nggak akan ada yang membedakanmu dari yang lain.</p><p>Jadi, Teman Kreatif, bersaing di dunia wirausaha itu tentang kreativitas dan keberanian. Jangan takut mengambil risiko dan selalu berinovasi. Jadilah pionir yang menginspirasi orang lain dan berperan aktif dalam membangun komunitas kewirausahaan yang positif dan sukses. Ayo, tampil beda, bersaing sehat, dan berjalan menuju puncak!</p><p>&nbsp;</p><p>--Alek</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p></p>
',
                'excerpt' => 'Dalam berwirausaha  perlu adanya kompetitor agar kita bisa tumbuh menjadi wirausahaan yang hebat. Persaingan yang dilakukan perlu persaingan yang sehat.',
                'counter' => 0,
                'date' => '2023-08-20',
                'status' => 0,
                'created_at' => '2023-09-01 05:59:49',
                'updated_at' => '2023-09-01 07:19:44',
                'user_id' => NULL,
            ),
            9 => 
            array (
                'id' => 69,
                'nama' => 'Plastik Ngeselin? Gak Perlu Galau! Ini Dia Trik-Trik Keren Buat \'Upgrade\' Sampah Plastik Jadi Kekinian!',
                'slug' => 'plastik-ngeselin-gak-perlu-galau-ini-dia-triktrik-keren-buat-upgrade-sampah-plastik-jadi-kekinian',
                'foto' => '',
            'detail' => '<p class="MsoNormal">Bete ga sih kalau kita nemu sampah plastik di jalan, mana banyak banget! Apalagi Indonesia masuk peringkat ke-5 penyumbang sampah terbesar di dunia. Kesel banget liat plastik yang bertebaran dimana-mana, suka kepikiran kalo plastik tuh susah diurai. Tapi tenang aja, ada trik-trik keren buat <em>ngejelimetin</em> plastik jadi bermanfaat buat kehidupan kita. Yuk, kita cek ide-ide keren yang bisa bikin plastik gak jadi masalah lagi.<p class="MsoNormal"><strong>Bangun Rumah dari Botol Plastik</strong></p><p class="MsoNormal">Ini lho, ide keren buat pake botol plastik jadi bahan bangunan.Cemporians bisa nge-<em>stacking</em> botol plastik dan isi dengan plastik lainnya. Hasilnya? <em>EcoBricks</em> yang kuat buat bangun rumah! Bukan cuma ngurangin plastik sampah, tapi juga bikin rumah jadi unik!</p><p class="MsoNormal"><strong>OOTD <em>(Outfit of The Day)</em> dari Plastik Daur Ulang</strong></p><p class="MsoNormal">Fashion gak mau ketinggalan. Sekarang banyak banget desainer yang pake plastik daur ulang buat bikin pakaian keren, tas, dan aksesori lainnya. <em>Cemporians</em> bisa tampil modis dan peduli lingkungan sekaligus!</p><p class="MsoNormal"><strong>Seni dan Kerajinan Tangan dengan Plastik Bekas</strong></p><p class="MsoNormal">Daripada buang plastik bekas, mending jadi kreatif! Buat hiasan dinding, lampu, atau meja dengan plastik bekas. Itu hasilnya bikin rumah makin kece dan lingkungan jadi lebih bersih.</p><p class="MsoNormal"><strong><em>3D Printing </em>yang Keren</strong></p><p class="MsoNormal">Teknologi <em>3D printing</em> gak kalah kece.<em> Cemporians</em> bisa cetak mainan, peralatan rumah tangga, atau apa aja pake plastik daur ulang. Hasilnya, barang-barang unik yang lo bikin sendiri!</p><p class="MsoNormal"><strong>Jadi Pahlawan dengan Kampanye Kesadaran Lingkungan</strong></p><p class="MsoNormal"><em>Cemporians</em> bisa bikin kampanye lingkungan yang gak biasa. Pameran seni, seminar, atau bikin video dokumenter keren buat ngasih tau orang-orang tentang bahaya sampah plastik. <em>Cemporians </em>bisa jadi pahlawan lingkungan!</p><p class="MsoNormal"><strong>Plastik Jadi Energi, Serius!</strong></p><p class="MsoNormal">Teknologi baru bisa ubah sampah plastik jadi energi. Ini bisa jadi sumber listrik atau bahan bakar alternatif. Jadi, plastik yang ngeselin bisa jadi sumber daya!</p><p class="MsoNormal"><strong>Ngajarin Adik Kecil Jadi Penyelamat Bumi</strong></p><p class="MsoNormal">Ajak adik-adik atau anak-anak kecil buat ikut dalam solusi ini. Bikin permainan edukatif atau kegiatan seru yang ngajarin mereka tentang plastik dan cara bikin dunia makin bersih.</p><p class="MsoNormal">Gak ada solusi ajaib buat atasi sampah plastik, tapi dengan ide-ide kreatif kayak gini, kita bisa bantu ngurangin masalah plastik dan bikin dunia kita jadi lebih keren. Kita harus bersama-sama bertindak buat lingkungan yang lebih bersih dan sehat. Jadi, ayo kita ubah sampah plastik jadi hal yang berguna dan kekinian!</p><p class="MsoNormal">?</p><p>?</p><p>?</p></p>',
            'excerpt' => 'Kita kerapkali dibingungkan dengan sampah plastik yang sulit diurai ini. Tak perluh risau, ada beberapa trik untuk (seenggaknya) bikin sampah plastik tidak berakhir di lautan.',
                'counter' => 29,
                'date' => '2023-09-15',
                'status' => 1,
                'created_at' => '2023-09-22 14:45:51',
                'updated_at' => '2023-11-26 16:57:21',
                'user_id' => 1,
            ),
            10 => 
            array (
                'id' => 70,
                'nama' => 'Por! Kreatif di dapur : Bikin kue kering dengan alat seadanya!',
                'slug' => 'por-kreatif-di-dapur-bikin-kue-kering-dengan-alat-seadanya',
                'foto' => '',
                'detail' => '<p class="MsoNormal">Bingung ga sih, ketika kita pengen berkreasi dalam memasak namun &ldquo;device&rdquo; yang kita punya sangat amat terbatas? Mimin tau banget sebosan apa cemporian ketika masaknya nasi goreng atau mie lagi. Gak usah se-flop itu! Mimin kini akan berbagi trik yang bisa cemporians lakukan di rumah dalam memasak dengan alat seadanya.<p class="MsoNormal">Pas kita lagi baca resep atau nonton video masak kerapkali<span style="mso-spacerun: yes;">&nbsp; </span>kita dipertemukan dengan hal yang bernama &ldquo;oven&rdquo;, &ldquo;mixer&rdquo;, atau benda yang ga ada di rumah. Seringnya sih pas nemu tutorial bikin kue dan semacamnya. Mimin akan bagi tips nih, gimana caranya bikin kue kering tanpa oven. Yuk, simak!</p><p class="MsoNormal"><!-- [if !supportLists]-->Pertama, kita butuh resep kue kering yang simple tapi enak. Misalnya, resep kue kering sederhana yang cuma butuh bahan-bahan dasar kaya tepung terigu, gula, mentega, telur, dan bahan pelengkap kayak cokelat chip atau kismis. Gampang, kan?</p><p class="MsoNormal"><!-- [if !supportLists]-->Langkah selanjutnya, buat adonan kue sesuai resep. Campur semua bahan dengan hati-hati sampe jadi adonan yang kental dan rata. Ini tahap yang bisa jadi asyik buat kita berekspresi dengan kreasi sendiri. Cobain variasi rasa dan tambahan bahan yang kamu suka!</p><p class="MsoNormal"><!-- [if !supportLists]-->Nah, sekarang yang paling seru! Kita gak butuh oven mahal untuk memanggang kue kita. Coba deh, panaskan teflon anti lengket atau wajan datar yang kamu punya. Gak perlu pake minyak banyak, cukup tipis-tipis aja supaya kue gak lengket.</p><p class="MsoNormal"><!-- [if !supportLists]-->Setelah wajan udah panas, taruh adonan kue di atasnya, dan tebar adonan dengan ukuran yang pas. Biarin aja sampe bagian bawahnya kecokelatan. Kalau udah, balik adonan pake spatula, dan tunggu bagian bawahnya juga jadi kecokelatan.</p><p class="MsoNormal"><!-- [if !supportLists]-->Kalau udah matang sempurna, angkat kue kering dari wajan. Biarkan dingin sebentar sebelum kamu nikmatin. Kue kering ala improvisasi siap dinikmati!</p><p class="MsoListParagraphCxSpLast">Tuh, gampang banget, kan? Jadi, gak usah galau lagi kalo kamu gak punya oven. Coba deh trik ini, dan kamu bisa terus eksperimen masak tanpa batasan peralatan. Kalau misalnya enak, siapa tau bisa dijadiin bisnis kecil-kecilan. Selamat mencoba, cemporians!</p><p>&nbsp;</p></p>
',
                'excerpt' => 'Tak semua rumah memiliki alat masak yang memadai. Namun keterbatasan ini bukanlah sebuah hal yang perlu dibesar-besarkan. Ada trik untuk membuat kue kering tanpa oven!',
                'counter' => 0,
                'date' => '2023-09-07',
                'status' => 0,
                'created_at' => '2023-09-23 15:33:02',
                'updated_at' => '2023-09-28 10:19:29',
                'user_id' => NULL,
            ),
        ));
        
        
    }
}