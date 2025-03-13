<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SettingsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('settings')->delete();
        
        \DB::table('settings')->insert(array (
            0 => 
            array (
                'id' => 5,
                'key' => 'tnc.html',
                'value' => '<p>Welcome to <em><strong>Simpel</strong></em>! Before you start using our website, please carefully read the following Terms and Conditions. By accessing or using our platform, you agree to be bound by these terms. If you do not agree with any part of these terms, you may not use our services.<p><strong>1. Acceptance of Terms</strong></p><p>By accessing or using <em><strong>Simpel</strong></em>, you acknowledge that you have read, understood, and agree to be bound by these Terms and Conditions. These terms may be updated from time to time, and it is your responsibility to review them periodically.</p><p><strong>2. Eligibility</strong></p><p>You must be at least 18 years old to use <em><strong>Simpel</strong></em>. By using the platform, you represent and warrant that you are 18 years of age or older and have the legal capacity to enter into these terms.</p><p><strong>3. User Account</strong></p><p>3.1. To access certain features of the platform, you may be required to create a user account. You agree to provide accurate, current, and complete information during the registration process and to update such information to keep it accurate, current, and complete.</p><p>3.2. You are responsible for maintaining the confidentiality of your account credentials and for all activities that occur under your account. Notify us immediately of any unauthorized use or security breach.</p><p><strong>4. User Content</strong></p><p>4.1. By submitting content, including but not limited to resumes, cover letters, and profile information, you grant [JobSeekers Platform] a non-exclusive, worldwide, royalty-free, perpetual, irrevocable, and sublicensable right to use, reproduce, modify, adapt, publish, translate, create derivative works from, distribute, and display such content.</p><p>4.2. You are solely responsible for the content you submit, and it must comply with applicable laws and regulations. [JobSeekers Platform] reserves the right to remove or refuse any content that violates these terms.</p><p><strong>5. Prohibited Activities</strong></p><p>You agree not to engage in any of the following activities:</p><p>5.1. Violating any applicable laws or regulations.</p><p>5.2. Posting false or misleading information.</p><p>5.3. Impersonating another person or entity.</p><p>5.4. Engaging in any form of harassment, hate speech, or discrimination.</p><p>5.5. Uploading viruses, malicious code, or any other harmful content.</p><p>5.6. Attempting to access unauthorized areas of the platform.</p><p><strong>6. Privacy Policy</strong></p><p>Our Privacy Policy explains how we collect, use, and disclose information about you. By using <em><strong>Simpel</strong></em>, you agree to our Privacy Policy, which is incorporated into these Terms and Conditions.</p><p><strong>7. Termination</strong></p><p><em><strong>Simpel</strong></em> reserves the right to terminate or suspend your account and access to the platform at its sole discretion, without notice, for any reason, including if you violate these terms.</p><p><strong>8. Disclaimer of Warranties</strong></p><p>[JobSeekers Platform] is provided "as is" and "as available" without any warranties of any kind. We do not guarantee the accuracy, completeness, or suitability of the platform for any purpose.</p><p><strong>9. Limitation of Liability</strong></p><p>To the fullest extent permitted by law, <em><strong>Simpel</strong></em> shall not be liable for any indirect, incidental, special, consequential, or punitive damages, or any loss of profits or revenues.</p><p><strong>10. Governing Law</strong></p><p>These Terms and Conditions are governed by and construed in accordance with the laws of [Jurisdiction]. Any dispute arising out of or in connection with these terms shall be resolved in the courts of [Jurisdiction].</p><p><strong>Contact Information:</strong></p><p>[Your Company Name]</p><p>[Address]</p><p>[Email]</p><p>[Phone]</p><p>By using <em><strong>Simpel</strong></em>, you agree to these Terms and Conditions. If you have any questions, please contact us at [Contact Information].</p><p></p><p></p></p>
',
                'created_at' => '2023-11-26 21:30:07',
                'updated_at' => '2023-11-26 21:46:20',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            1 => 
            array (
                'id' => 6,
                'key' => 'tnc.title',
                'value' => 'Terms and conditions',
                'created_at' => '2023-11-26 21:30:08',
                'updated_at' => '2023-11-26 21:46:25',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            2 => 
            array (
                'id' => 10,
                'key' => 'setting.home.service.visible',
                'value' => '1',
                'created_at' => '2023-11-26 21:55:42',
                'updated_at' => '2023-11-26 21:55:42',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            3 => 
            array (
                'id' => 11,
                'key' => 'setting.home.service.title',
                'value' => 'We Present You an <br> ALL- IN HR SERVICE',
                'created_at' => '2023-11-26 21:55:43',
                'updated_at' => '2023-11-26 21:55:43',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            4 => 
            array (
                'id' => 12,
                'key' => 'setting.home.service.sub_title',
                'value' => 'You just need to provide the requirements. <br> We will manage the end-to-end staffing process, hassie free !',
                'created_at' => '2023-11-26 21:55:43',
                'updated_at' => '2023-11-26 21:55:43',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            5 => 
            array (
                'id' => 13,
                'key' => 'setting.home.service.footer',
                'value' => '<p>CONTRACT WORKERS WORKING 40 HOURS A WEEK WITH FIXED LENGTH DEPLOYMENT</p>
<p></p>
<p>PART - TIME</p>
<p>ON- DEMAND WORKERS WORKING LESS THAN 40 HOURS A WEEK</p>
<p>FULL- TIME</p>',
                'created_at' => '2023-11-26 21:55:43',
                'updated_at' => '2023-11-26 21:55:43',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            6 => 
            array (
                'id' => 14,
                'key' => 'register.title',
                'value' => 'Opportunity',
                'created_at' => '2023-11-27 04:17:39',
                'updated_at' => '2023-12-05 19:53:03',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            7 => 
            array (
                'id' => 15,
                'key' => 'register.html',
            'value' => '<h2 class="fw-bold mb-3">Kurir POS antar Surat (judul)<ol>
<li>Lokasi: Jakarta Selatan</li>
<li>Jobdesk: <br>
<ul>
<li>- Mengantarkan surat ke alamat yang sudah ditentukan</li>
</ul>
</li>
<li>Kualifikasi: <br>
<ul>
<li>Umur max 40 tahun</li>
<li>Paham area Jabodetabek</li>
</ul>
</li>
<li>Benefit: <br>
<ul>
<li>Gaji pokok : 2.000.000</li>
<li>Bensin + Maintenance : 500.000</li>
<li>Persurat : 2.500 (diluar gaji pokok + bensin &amp; maintance)</li>
</ul>
</li>
</ol><p>Click here for further detail: <a href="http://jobs.staffinc.co/PT-Kami-Mitra-Indonesia/13927"> http://jobs.staffinc.co/PT-Kami-Mitra-Indonesia/13927 </a></p></h2>
',
                'created_at' => '2023-11-27 04:17:39',
                'updated_at' => '2023-12-05 19:53:03',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            8 => 
            array (
                'id' => 16,
                'key' => 'setting.landing_page.services.visible',
                'value' => '1',
                'created_at' => '2024-01-23 23:27:18',
                'updated_at' => '2024-01-23 23:27:18',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            9 => 
            array (
                'id' => 17,
                'key' => 'setting.landing_page.services.title',
                'value' => 'Our <span class="color1">Services</span>',
                'created_at' => '2024-01-23 23:27:18',
                'updated_at' => '2024-01-23 23:27:18',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            10 => 
            array (
                'id' => 18,
                'key' => 'setting.landing_page.services.sub_title',
                'value' => 'Infinite Possibilities, Impeccable Events,
Trust Us for Perfection.',
                'created_at' => '2024-01-23 23:27:18',
                'updated_at' => '2024-01-23 23:27:31',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            11 => 
            array (
                'id' => 19,
                'key' => 'setting.landing_page.client.visible',
                'value' => '1',
                'created_at' => '2024-01-24 22:09:20',
                'updated_at' => '2024-01-24 22:09:20',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            12 => 
            array (
                'id' => 20,
                'key' => 'setting.landing_page.client.title',
                'value' => 'Our <span class="color1">Clients</span>',
                'created_at' => '2024-01-24 22:09:20',
                'updated_at' => '2024-01-24 22:09:20',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            13 => 
            array (
                'id' => 21,
                'key' => 'setting.landing_page.client.sub_title',
                'value' => 'Building Trust, Creating Experiences: 
Your Events, Our Commitment.',
                'created_at' => '2024-01-24 22:09:20',
                'updated_at' => '2024-01-24 22:10:38',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            14 => 
            array (
                'id' => 22,
                'key' => 'setting.landing_page.articles.visible',
                'value' => '0',
                'created_at' => '2024-01-24 22:25:19',
                'updated_at' => '2024-03-12 22:49:35',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            15 => 
            array (
                'id' => 23,
                'key' => 'setting.landing_page.articles.title',
                'value' => 'Our News Updates',
                'created_at' => '2024-01-24 22:25:19',
                'updated_at' => '2024-01-24 22:25:19',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            16 => 
            array (
                'id' => 24,
                'key' => 'setting.landing_page.articles.sub_title',
                'value' => 'Check Our
Recent Articles',
                'created_at' => '2024-01-24 22:25:19',
                'updated_at' => '2024-03-12 22:49:35',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            17 => 
            array (
                'id' => 25,
                'key' => 'setting.landing_page.services.foto',
                'value' => '20240131184057.jpg',
                'created_at' => '2024-01-31 18:40:57',
                'updated_at' => '2024-01-31 18:40:57',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            18 => 
            array (
                'id' => 26,
                'key' => 'setting.landing_page.form.visible',
                'value' => '1',
                'created_at' => '2024-03-12 21:19:55',
                'updated_at' => '2024-03-12 21:21:44',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            19 => 
            array (
                'id' => 27,
                'key' => 'setting.landing_page.form.title',
                'value' => 'LET\'S MAKE<br>SOMETHING GREAT<br>TOGETHER!',
                'created_at' => '2024-03-12 21:19:55',
                'updated_at' => '2024-04-22 07:25:37',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            20 => 
            array (
                'id' => 28,
                'key' => 'setting.landing_page.form.name_label',
                'value' => 'NAME:',
                'created_at' => '2024-03-12 21:19:55',
                'updated_at' => '2024-03-12 21:19:55',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            21 => 
            array (
                'id' => 29,
                'key' => 'setting.landing_page.form.email_label',
                'value' => 'EMAIL:',
                'created_at' => '2024-03-12 21:19:55',
                'updated_at' => '2024-03-12 21:19:55',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            22 => 
            array (
                'id' => 30,
                'key' => 'setting.landing_page.form.phone_label',
                'value' => 'PHONE NUMBER:',
                'created_at' => '2024-03-12 21:19:55',
                'updated_at' => '2024-03-12 21:19:55',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            23 => 
            array (
                'id' => 31,
                'key' => 'setting.landing_page.form.submit_label',
                'value' => 'SUBMIT',
                'created_at' => '2024-03-12 21:19:55',
                'updated_at' => '2024-03-12 21:19:55',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            24 => 
            array (
                'id' => 32,
                'key' => 'setting.admin.app.title',
                'value' => 'Geominerba',
                'created_at' => '2025-03-12 07:42:34',
                'updated_at' => '2025-03-12 07:42:34',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            25 => 
            array (
                'id' => 33,
                'key' => 'setting.admin.app.copyright',
                'value' => 'Copyrights © 2025 PPSDM Geologi Mineral dan Batubara. All Rights Reserved.',
                'created_at' => '2025-03-12 07:42:34',
                'updated_at' => '2025-03-12 07:42:34',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            26 => 
            array (
                'id' => 34,
                'key' => 'setting.admin.app.preloader',
                'value' => '0',
                'created_at' => '2025-03-12 07:42:34',
                'updated_at' => '2025-03-12 07:42:34',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            27 => 
            array (
                'id' => 35,
                'key' => 'setting.admin.app.foto_dark_landscape_mode',
                'value' => 'upload/setting/admin/logo/foto_dark_landscape_mode20250312074242.png',
                'created_at' => '2025-03-12 07:42:34',
                'updated_at' => '2025-03-12 07:42:42',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            28 => 
            array (
                'id' => 36,
                'key' => 'setting.admin.app.foto_light_landscape_mode',
                'value' => 'upload/setting/admin/logo/foto_light_landscape_mode20250312074242.png',
                'created_at' => '2025-03-12 07:42:34',
                'updated_at' => '2025-03-12 07:42:42',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            29 => 
            array (
                'id' => 37,
                'key' => 'setting.admin.app.foto_dark_mode',
                'value' => 'upload/setting/admin/logo/foto_dark_mode20250312074243.png',
                'created_at' => '2025-03-12 07:42:34',
                'updated_at' => '2025-03-12 07:42:43',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            30 => 
            array (
                'id' => 38,
                'key' => 'setting.admin.app.foto_light_mode',
                'value' => 'upload/setting/admin/logo/foto_light_mode20250312074243.png',
                'created_at' => '2025-03-12 07:42:34',
                'updated_at' => '2025-03-12 07:42:43',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            31 => 
            array (
                'id' => 39,
                'key' => 'setting.admin.meta.author',
                'value' => 'Geominerba',
                'created_at' => '2025-03-12 07:42:41',
                'updated_at' => '2025-03-12 07:42:41',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            32 => 
            array (
                'id' => 40,
                'key' => 'setting.admin.meta.keyword',
                'value' => 'Geominerba',
                'created_at' => '2025-03-12 07:42:41',
                'updated_at' => '2025-03-12 07:42:41',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            33 => 
            array (
                'id' => 41,
                'key' => 'setting.admin.meta.description',
                'value' => 'Copyrights © 2021 PPSDM Geologi Mineral dan Batubara. All Rights Reserved.',
                'created_at' => '2025-03-12 07:42:41',
                'updated_at' => '2025-03-12 07:42:41',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            34 => 
            array (
                'id' => 42,
                'key' => 'setting.front.app.title',
                'value' => 'Geominerba',
                'created_at' => '2025-03-12 07:43:24',
                'updated_at' => '2025-03-12 07:43:24',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            35 => 
            array (
                'id' => 43,
                'key' => 'setting.front.app.copyright',
                'value' => 'Copyrights © 2025 PPSDM Geologi Mineral dan Batubara. All Rights Reserved.',
                'created_at' => '2025-03-12 07:43:24',
                'updated_at' => '2025-03-12 07:43:24',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            36 => 
            array (
                'id' => 44,
                'key' => 'setting.front.app.preloader',
                'value' => '0',
                'created_at' => '2025-03-12 07:43:24',
                'updated_at' => '2025-03-12 07:43:24',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            37 => 
            array (
                'id' => 45,
                'key' => 'setting.front.app.no_whatsapp',
                'value' => '628512345678',
                'created_at' => '2025-03-12 07:45:19',
                'updated_at' => '2025-03-12 07:45:19',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            38 => 
            array (
                'id' => 46,
                'key' => 'setting.front.app.foto_dark_landscape_mode',
                'value' => 'upload/setting/front/logo/foto_dark_landscape_mode20250312074519.png',
                'created_at' => '2025-03-12 07:45:19',
                'updated_at' => '2025-03-12 07:45:19',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            39 => 
            array (
                'id' => 47,
                'key' => 'setting.front.app.foto_light_landscape_mode',
                'value' => 'upload/setting/front/logo/foto_light_landscape_mode20250312074519.png',
                'created_at' => '2025-03-12 07:45:19',
                'updated_at' => '2025-03-12 07:45:19',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            40 => 
            array (
                'id' => 48,
                'key' => 'setting.front.app.foto_dark_mode',
                'value' => 'upload/setting/front/logo/foto_dark_mode20250312074519.png',
                'created_at' => '2025-03-12 07:45:19',
                'updated_at' => '2025-03-12 07:45:19',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            41 => 
            array (
                'id' => 49,
                'key' => 'setting.front.app.foto_light_mode',
                'value' => 'upload/setting/front/logo/foto_light_mode20250312074519.png',
                'created_at' => '2025-03-12 07:45:19',
                'updated_at' => '2025-03-12 07:45:19',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
        ));
        
        
    }
}