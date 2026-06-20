<?php

return array (
  'sections' => 
  array (
    'profil' => 
    array (
      'order' => 1,
      'label' => 'BAHAGIAN 1: PROFIL',
      'subsections' => 
      array (
        'Seksyen I: Seksyen I merupakan maklumat profil berkaitan PTJ masing-masing.' => 
        array (
          '1.S1' => 
          array (
            'indicator_key' => 'profil_seksyen_1_bundle',
            'code' => '1.S1',
            'question' => 'Kelengkapan maklumat profil PTJ (Butiran 1 hingga 5)',
            'max' => 5.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'profil_seksyen_1_bundle_option_1',
                'label' => 'Tidak lengkap',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'profil_seksyen_1_bundle_option_2',
                'label' => 'Lengkap',
                'score' => 5.0,
              ),
            ),
            'source_indicator_keys' => 
            array (
              0 => 'profil_1_1_pusat_tanggungjawab',
              1 => 'profil_1_2_nama_dekan',
              2 => 'profil_1_3_no_vot',
              3 => 'profil_1_4_nama',
              4 => 'profil_1_4_jawatan',
              5 => 'profil_1_4_telefon',
              6 => 'profil_1_4_emel',
              7 => 'profil_1_5_jumlah_bangunan',
            ),
          ),
        ),
        'Seksyen II: Seksyen II merupakan bahagian yang menerangkan Sekolah/Pejabat/Bahagian/Unit di tempat anda. Semua soalan bergantung kepada maklumat/data di Sekolah/Pejabat/Bahagian/Unit.' => 
        array (
          '1.S2A' => 
          array (
            'indicator_key' => 'profil_seksyen_2_bundle',
            'code' => '1.S2A',
            'question' => 'Kelengkapan maklumat staf dan pelajar (Butiran 1 hingga 5)',
            'max' => 2.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'profil_seksyen_2_bundle_option_1',
                'label' => 'Tidak lengkap',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'profil_seksyen_2_bundle_option_2',
                'label' => 'Lengkap',
                'score' => 2.0,
              ),
            ),
            'source_indicator_keys' => 
            array (
              0 => 'profil_2_1_jumlah_staf',
              1 => 'profil_2_2_jumlah_staf_tetap',
              2 => 'profil_2_3_jumlah_staf_kontrak',
              3 => 'profil_2_4_jumlah_pelajar',
              4 => 'profil_2_5_jumlah_pelajar_antarabangsa',
            ),
          ),
          '1.S2B' => 
          array (
            'indicator_key' => 'profil_2_6_pengiktirafan',
            'code' => '1.S2B',
            'question' => 'Pengiktirafan (Anugerah) berkaitan kelestarian',
            'max' => 1.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'profil_2_6_pengiktirafan_option_1',
                'label' => 'Tiada',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'profil_2_6_pengiktirafan_option_2',
                'label' => 'Ada',
                'score' => 1.0,
              ),
            ),
            'source_indicator_keys' => 
            array (
              0 => 'profil_2_6_pengiktirafan',
            ),
          ),
          '1.S2C' => 
          array (
            'indicator_key' => 'profil_2_7_peta_kawasan',
            'code' => '1.S2C',
            'question' => 'Peta kawasan PTJ',
            'max' => 1.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'profil_2_7_peta_kawasan_option_1',
                'label' => 'Tiada',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'profil_2_7_peta_kawasan_option_2',
                'label' => 'Ada',
                'score' => 1.0,
              ),
            ),
            'source_indicator_keys' => 
            array (
              0 => 'profil_2_7_peta_kawasan',
            ),
          ),
          '1.S2D' => 
          array (
            'indicator_key' => 'profil_2_8_laman_bundle',
            'code' => '1.S2D',
            'question' => 'Laman sesawang / socmed / FB / IG',
            'max' => 6.0,
            'parts' => 
            array (
              0 => 
              array (
                'key' => 'laman_sesawang',
                'label' => 'Laman sesawang / socmed / FB / IG',
                'options' => 
                array (
                  0 => 
                  array (
                    'code' => 'profil_2_8_laman_bundle_option_1',
                    'label' => 'Tiada',
                    'score' => 0.0,
                  ),
                  1 => 
                  array (
                    'code' => 'profil_2_8_laman_bundle_option_2',
                    'label' => 'Ya',
                    'score' => 4.0,
                  ),
                ),
                'extras' => 
                array (
                ),
              ),
              1 => 
              array (
                'key' => 'tarikh_kemaskini',
                'label' => 'Tarikh kemaskini',
                'options' => 
                array (
                  0 => 
                  array (
                    'code' => 'profil_2_8_laman_bundle_option_3',
                    'label' => 'Tiada',
                    'score' => 0.0,
                  ),
                  1 => 
                  array (
                    'code' => 'profil_2_8_laman_bundle_option_4',
                    'label' => 'Dikemaskini',
                    'score' => 2.0,
                  ),
                ),
                'extras' => 
                array (
                ),
              ),
            ),
            'source_indicator_keys' => 
            array (
              0 => 'profil_2_8_link_pembuktian',
              1 => 'profil_2_8_tarikh_kemaskini',
            ),
          ),
        ),
      ),
      'indicators' => 
      array (
        'profil_seksyen_1_bundle' => 
        array (
          'indicator_key' => 'profil_seksyen_1_bundle',
          'code' => '1.S1',
          'question' => 'Kelengkapan maklumat profil PTJ (Butiran 1 hingga 5)',
          'max' => 5.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'profil_seksyen_1_bundle_option_1',
              'label' => 'Tidak lengkap',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'profil_seksyen_1_bundle_option_2',
              'label' => 'Lengkap',
              'score' => 5.0,
            ),
          ),
          'source_indicator_keys' => 
          array (
            0 => 'profil_1_1_pusat_tanggungjawab',
            1 => 'profil_1_2_nama_dekan',
            2 => 'profil_1_3_no_vot',
            3 => 'profil_1_4_nama',
            4 => 'profil_1_4_jawatan',
            5 => 'profil_1_4_telefon',
            6 => 'profil_1_4_emel',
            7 => 'profil_1_5_jumlah_bangunan',
          ),
        ),
        'profil_seksyen_2_bundle' => 
        array (
          'indicator_key' => 'profil_seksyen_2_bundle',
          'code' => '1.S2A',
          'question' => 'Kelengkapan maklumat staf dan pelajar (Butiran 1 hingga 5)',
          'max' => 2.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'profil_seksyen_2_bundle_option_1',
              'label' => 'Tidak lengkap',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'profil_seksyen_2_bundle_option_2',
              'label' => 'Lengkap',
              'score' => 2.0,
            ),
          ),
          'source_indicator_keys' => 
          array (
            0 => 'profil_2_1_jumlah_staf',
            1 => 'profil_2_2_jumlah_staf_tetap',
            2 => 'profil_2_3_jumlah_staf_kontrak',
            3 => 'profil_2_4_jumlah_pelajar',
            4 => 'profil_2_5_jumlah_pelajar_antarabangsa',
          ),
        ),
        'profil_2_6_pengiktirafan' => 
        array (
          'indicator_key' => 'profil_2_6_pengiktirafan',
          'code' => '1.S2B',
          'question' => 'Pengiktirafan (Anugerah) berkaitan kelestarian',
          'max' => 1.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'profil_2_6_pengiktirafan_option_1',
              'label' => 'Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'profil_2_6_pengiktirafan_option_2',
              'label' => 'Ada',
              'score' => 1.0,
            ),
          ),
          'source_indicator_keys' => 
          array (
            0 => 'profil_2_6_pengiktirafan',
          ),
        ),
        'profil_2_7_peta_kawasan' => 
        array (
          'indicator_key' => 'profil_2_7_peta_kawasan',
          'code' => '1.S2C',
          'question' => 'Peta kawasan PTJ',
          'max' => 1.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'profil_2_7_peta_kawasan_option_1',
              'label' => 'Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'profil_2_7_peta_kawasan_option_2',
              'label' => 'Ada',
              'score' => 1.0,
            ),
          ),
          'source_indicator_keys' => 
          array (
            0 => 'profil_2_7_peta_kawasan',
          ),
        ),
        'profil_2_8_laman_bundle' => 
        array (
          'indicator_key' => 'profil_2_8_laman_bundle',
          'code' => '1.S2D',
          'question' => 'Laman sesawang / socmed / FB / IG',
          'max' => 6.0,
          'parts' => 
          array (
            0 => 
            array (
              'key' => 'laman_sesawang',
              'label' => 'Laman sesawang / socmed / FB / IG',
              'options' => 
              array (
                0 => 
                array (
                  'code' => 'profil_2_8_laman_bundle_option_1',
                  'label' => 'Tiada',
                  'score' => 0.0,
                ),
                1 => 
                array (
                  'code' => 'profil_2_8_laman_bundle_option_2',
                  'label' => 'Ya',
                  'score' => 4.0,
                ),
              ),
              'extras' => 
              array (
              ),
            ),
            1 => 
            array (
              'key' => 'tarikh_kemaskini',
              'label' => 'Tarikh kemaskini',
              'options' => 
              array (
                0 => 
                array (
                  'code' => 'profil_2_8_laman_bundle_option_3',
                  'label' => 'Tiada',
                  'score' => 0.0,
                ),
                1 => 
                array (
                  'code' => 'profil_2_8_laman_bundle_option_4',
                  'label' => 'Dikemaskini',
                  'score' => 2.0,
                ),
              ),
              'extras' => 
              array (
              ),
            ),
          ),
          'source_indicator_keys' => 
          array (
            0 => 'profil_2_8_link_pembuktian',
            1 => 'profil_2_8_tarikh_kemaskini',
          ),
        ),
      ),
      'marking_code_map' => 
      array (
      ),
      'max' => 15.0,
    ),
    'pengurusan' => 
    array (
      'order' => 2,
      'label' => 'BAHAGIAN 2: ELEMEN PENGURUSAN',
      'subsections' => 
      array (
        '2.1 Polisi dan Organisasi Kelestarian' => 
        array (
          '2.1.1' => 
          array (
            'code' => '2.1.1',
            'question' => 'Adakah organisasi anda mempunyai jawatankuasa tetap dan/atau penyelaras kelestarian di peringkat PTJ? (cth : carta organisasi, jawatankuasa dll)',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'pengurusan_2_1_1_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'pengurusan_2_1_1_option_2',
                'label' => 'Ya & Bukti Organisasi - Google Drive',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'pengurusan_2_1_1_option_3',
                'label' => 'Ya & Bukti Organisasi - Link Website',
                'score' => 3.0,
              ),
            ),
          ),
          '2.1.2' => 
          array (
            'code' => '2.1.2',
            'question' => 'Polisi Kelestarian UTM perlu diambil kira dalam perancangan PTJ.
Adakah PTJ/Pejabat/Unit/Bahagian mengambilkira polisi kelestarian UTM?',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'pengurusan_2_1_2_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'pengurusan_2_1_2_option_2',
                'label' => 'Ya',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'pengurusan_2_1_2_option_3',
                'label' => 'Ya dengan bukti yang dipamerkan dengan jelas',
                'score' => 3.0,
              ),
            ),
          ),
        ),
        '2.2 Perlaksanaan Aktiviti Kelestarian' => 
        array (
          '2.2.1' => 
          array (
            'code' => '2.2.1',
            'question' => 'Senaraikan perlaksanaan berkaitan inisiatif kelestarian bagi menyokong pelan tindakan di peringkat PTJ  atau UTM dengan mengemukakan bukti',
            'max' => 13.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'pengurusan_2_2_1_option_1',
                'label' => 'UTM: 1 perlaksanaan inisiatif - Tiada',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'pengurusan_2_2_1_option_2',
                'label' => 'Link Google Drive',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'pengurusan_2_2_1_option_3',
                'label' => 'Link Website',
                'score' => 3.0,
              ),
              3 => 
              array (
                'code' => 'pengurusan_2_2_1_option_4',
                'label' => 'Negeri: 1 perlaksanaan inisiatif - Tiada',
                'score' => 0.0,
              ),
              4 => 
              array (
                'code' => 'pengurusan_2_2_1_option_5',
                'label' => 'Negeri: 1 perlaksanaan inisiatif - Link Google Drive',
                'score' => 1.0,
              ),
              5 => 
              array (
                'code' => 'pengurusan_2_2_1_option_6',
                'label' => 'Negeri: 1 perlaksanaan inisiatif - Link Website',
                'score' => 3.0,
              ),
              6 => 
              array (
                'code' => 'pengurusan_2_2_1_option_7',
                'label' => 'Nasional : 1 perlaksanaan inisiatif - Tiada',
                'score' => 0.0,
              ),
              7 => 
              array (
                'code' => 'pengurusan_2_2_1_option_8',
                'label' => 'Nasional : 1 perlaksanaan inisiatif - Link Google Drive',
                'score' => 1.0,
              ),
              8 => 
              array (
                'code' => 'pengurusan_2_2_1_option_9',
                'label' => 'Nasional : 1 perlaksanaan inisiatif - Link Website',
                'score' => 3.0,
              ),
              9 => 
              array (
                'code' => 'pengurusan_2_2_1_option_10',
                'label' => 'Antarabangsa : 1 perlaksanaan inisiatif - Tiada',
                'score' => 0.0,
              ),
              10 => 
              array (
                'code' => 'pengurusan_2_2_1_option_11',
                'label' => 'Antarabangsa : 1 perlaksanaan inisiatif - Link Google Drive',
                'score' => 1.0,
              ),
              11 => 
              array (
                'code' => 'pengurusan_2_2_1_option_12',
                'label' => 'Antarabangsa : 1 perlaksanaan inisiatif - Link Website',
                'score' => 3.0,
              ),
              12 => 
              array (
                'code' => 'pengurusan_2_2_1_option_13',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '2.2.2' => 
          array (
            'code' => '2.2.2',
            'question' => 'Sumbangan PTJ/individu terhadap impak kelestarian 
Memberi nasihat pakar khusus kepada kerajaan tempatan, wilayah atau negara (contohnya melalui panduan dasar, penyertaan dalam jawatankuasa, penyediaan bukti)',
            'max' => 10.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'pengurusan_2_2_2_option_1',
                'label' => 'Kerajaan tempatan/persekutuan - Tiada',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'pengurusan_2_2_2_option_2',
                'label' => 'Link Google Drive',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'pengurusan_2_2_2_option_3',
                'label' => 'Link Website',
                'score' => 3.0,
              ),
              3 => 
              array (
                'code' => 'pengurusan_2_2_2_option_4',
                'label' => 'Wilayah - Tiada',
                'score' => 0.0,
              ),
              4 => 
              array (
                'code' => 'pengurusan_2_2_2_option_5',
                'label' => 'Wilayah - Link Google Drive',
                'score' => 1.0,
              ),
              5 => 
              array (
                'code' => 'pengurusan_2_2_2_option_6',
                'label' => 'Wilayah - Link Website',
                'score' => 3.0,
              ),
              6 => 
              array (
                'code' => 'pengurusan_2_2_2_option_7',
                'label' => 'Negara - Tiada',
                'score' => 0.0,
              ),
              7 => 
              array (
                'code' => 'pengurusan_2_2_2_option_8',
                'label' => 'Negara - Link Google Drive',
                'score' => 1.0,
              ),
              8 => 
              array (
                'code' => 'pengurusan_2_2_2_option_9',
                'label' => 'Negara - Link Website',
                'score' => 3.0,
              ),
              9 => 
              array (
                'code' => 'pengurusan_2_2_2_option_10',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '2.2.3' => 
          array (
            'code' => '2.2.3',
            'question' => 'Senaraikan wakil dari PTJ/individu yang terpilih dalam badan pemerintahan tertinggi universiti dari kalangan staf',
            'max' => 4.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'pengurusan_2_2_3_option_1',
                'label' => 'Tiada',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'pengurusan_2_2_3_option_2',
                'label' => 'Senarai & bukti (1 hingga 2)',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'pengurusan_2_2_3_option_3',
                'label' => 'Senarai & Bukti (> 2)',
                'score' => 3.0,
              ),
              3 => 
              array (
                'code' => 'pengurusan_2_2_3_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '2.2.4' => 
          array (
            'code' => '2.2.4',
            'question' => 'Adakah PTJ memperuntukkan dana untuk program kelestarian?',
            'max' => 4.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'pengurusan_2_2_4_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'pengurusan_2_2_4_option_2',
                'label' => 'Ya',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'pengurusan_2_2_4_option_3',
                'label' => 'Ya & Bukti',
                'score' => 3.0,
              ),
              3 => 
              array (
                'code' => 'pengurusan_2_2_4_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
        ),
        '2.3 Pengurusan Fasiliti' => 
        array (
          '2.3.1' => 
          array (
            'code' => '2.3.1',
            'question' => 'Nyatakan garis panduan berhubung pengurusan fasiliti yang digunakan di PTJ (contohnya seperti dokumen garis panduan, terma rujukan, pekeliling umum, surat rasmi, dll)',
            'max' => 4.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'pengurusan_2_3_1_option_1',
                'label' => 'Tanpa bukti',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'pengurusan_2_3_1_option_2',
                'label' => 'Bukti (Tanpa pengesahan)',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'pengurusan_2_3_1_option_3',
                'label' => 'Bukti (Dgn Pengesahan)',
                'score' => 3.0,
              ),
              3 => 
              array (
                'code' => 'pengurusan_2_3_1_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '2.3.2' => 
          array (
            'code' => '2.3.2',
            'question' => 'Kemukakan bentuk penilaian pengurusan fasiliti bagi tujuan kelestarian. (Cth: Audit / Laporan Berkala / Laporan Tahunan',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'pengurusan_2_3_2_option_1',
                'label' => 'Tiada bukti',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'pengurusan_2_3_2_option_2',
                'label' => 'Ada audit, laporan, berkala dan laporan tahunan',
                'score' => 2.0,
              ),
              2 => 
              array (
                'code' => 'pengurusan_2_3_2_option_3',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
        ),
        '2.4 Pengurusan Risiko' => 
        array (
          '2.4.1' => 
          array (
            'code' => '2.4.1',
            'question' => 'Adakah PTJ mempunyai pelan dan manual pencegahan bencana?',
            'max' => 2.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'pengurusan_2_4_1_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'pengurusan_2_4_1_option_2',
                'label' => 'Ya',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'pengurusan_2_4_1_option_3',
                'label' => 'Ya & Bukti',
                'score' => 2.0,
              ),
            ),
          ),
          '2.4.2' => 
          array (
            'code' => '2.4.2',
            'question' => 'Adakah PTJ mengadakan latihan kecemasan dengan semua staf/pelajar pada setiap tahun dan menerangkan kaedah persediaan menghadapi bencana?',
            'max' => 2.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'pengurusan_2_4_2_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'pengurusan_2_4_2_option_2',
                'label' => 'Ya',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'pengurusan_2_4_2_option_3',
                'label' => 'Ya & Bukti',
                'score' => 2.0,
              ),
            ),
          ),
          '2.4.3' => 
          array (
            'code' => '2.4.3',
            'question' => 'Adakah fakulti mempunyai kerjasama dengan pihak luar (seperti NGO atau organisasi kelestarian) untuk meningkatkan keberkesanan pengurusan risiko kelestarian?',
            'max' => 2.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'pengurusan_2_4_3_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'pengurusan_2_4_3_option_2',
                'label' => 'Ya',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'pengurusan_2_4_3_option_3',
                'label' => 'Ya & Bukti',
                'score' => 2.0,
              ),
            ),
          ),
          '2.4.4' => 
          array (
            'code' => '2.4.4',
            'question' => 'Adakah PTJ mengambil kira sistem sokongan perubatan semasa bencana dengan kerjasama organisasi?',
            'max' => 2.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'pengurusan_2_4_4_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'pengurusan_2_4_4_option_2',
                'label' => 'Ya',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'pengurusan_2_4_4_option_3',
                'label' => 'Ya & Bukti',
                'score' => 2.0,
              ),
            ),
          ),
          '2.4.5' => 
          array (
            'code' => '2.4.5',
            'question' => 'Senaraikan  kempen / taklimat / promosi / aktiviti / program yang dianjurkan berkaitan pengurusan risiko/pelan bencana melibatkan NGO.',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'pengurusan_2_4_5_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'pengurusan_2_4_5_option_2',
                'label' => 'Ya',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'pengurusan_2_4_5_option_3',
                'label' => 'Ya & Bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'pengurusan_2_4_5_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
              4 => 
              array (
                'code' => 'pengurusan_2_4_5_option_5',
                'label' => 'Penerangan - JUMLAH MARKAH',
                'score' => 0.0,
              ),
            ),
          ),
        ),
      ),
      'indicators' => 
      array (
        'pengurusan_2_1_1' => 
        array (
          'code' => '2.1.1',
          'question' => 'Adakah organisasi anda mempunyai jawatankuasa tetap dan/atau penyelaras kelestarian di peringkat PTJ? (cth : carta organisasi, jawatankuasa dll)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_1_1_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_1_1_option_2',
              'label' => 'Ya & Bukti Organisasi - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_1_1_option_3',
              'label' => 'Ya & Bukti Organisasi - Link Website',
              'score' => 3.0,
            ),
          ),
        ),
        'pengurusan_2_1_2' => 
        array (
          'code' => '2.1.2',
          'question' => 'Polisi Kelestarian UTM perlu diambil kira dalam perancangan PTJ.
Adakah PTJ/Pejabat/Unit/Bahagian mengambilkira polisi kelestarian UTM?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_1_2_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_1_2_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_1_2_option_3',
              'label' => 'Ya dengan bukti yang dipamerkan dengan jelas',
              'score' => 3.0,
            ),
          ),
        ),
        'pengurusan_2_2_1' => 
        array (
          'code' => '2.2.1',
          'question' => 'Senaraikan perlaksanaan berkaitan inisiatif kelestarian bagi menyokong pelan tindakan di peringkat PTJ  atau UTM dengan mengemukakan bukti',
          'max' => 13.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_2_1_option_1',
              'label' => 'UTM: 1 perlaksanaan inisiatif - Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_2_1_option_2',
              'label' => 'Link Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_2_1_option_3',
              'label' => 'Link Website',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'pengurusan_2_2_1_option_4',
              'label' => 'Negeri: 1 perlaksanaan inisiatif - Tiada',
              'score' => 0.0,
            ),
            4 => 
            array (
              'code' => 'pengurusan_2_2_1_option_5',
              'label' => 'Negeri: 1 perlaksanaan inisiatif - Link Google Drive',
              'score' => 1.0,
            ),
            5 => 
            array (
              'code' => 'pengurusan_2_2_1_option_6',
              'label' => 'Negeri: 1 perlaksanaan inisiatif - Link Website',
              'score' => 3.0,
            ),
            6 => 
            array (
              'code' => 'pengurusan_2_2_1_option_7',
              'label' => 'Nasional : 1 perlaksanaan inisiatif - Tiada',
              'score' => 0.0,
            ),
            7 => 
            array (
              'code' => 'pengurusan_2_2_1_option_8',
              'label' => 'Nasional : 1 perlaksanaan inisiatif - Link Google Drive',
              'score' => 1.0,
            ),
            8 => 
            array (
              'code' => 'pengurusan_2_2_1_option_9',
              'label' => 'Nasional : 1 perlaksanaan inisiatif - Link Website',
              'score' => 3.0,
            ),
            9 => 
            array (
              'code' => 'pengurusan_2_2_1_option_10',
              'label' => 'Antarabangsa : 1 perlaksanaan inisiatif - Tiada',
              'score' => 0.0,
            ),
            10 => 
            array (
              'code' => 'pengurusan_2_2_1_option_11',
              'label' => 'Antarabangsa : 1 perlaksanaan inisiatif - Link Google Drive',
              'score' => 1.0,
            ),
            11 => 
            array (
              'code' => 'pengurusan_2_2_1_option_12',
              'label' => 'Antarabangsa : 1 perlaksanaan inisiatif - Link Website',
              'score' => 3.0,
            ),
            12 => 
            array (
              'code' => 'pengurusan_2_2_1_option_13',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'pengurusan_2_2_2' => 
        array (
          'code' => '2.2.2',
          'question' => 'Sumbangan PTJ/individu terhadap impak kelestarian 
Memberi nasihat pakar khusus kepada kerajaan tempatan, wilayah atau negara (contohnya melalui panduan dasar, penyertaan dalam jawatankuasa, penyediaan bukti)',
          'max' => 10.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_2_2_option_1',
              'label' => 'Kerajaan tempatan/persekutuan - Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_2_2_option_2',
              'label' => 'Link Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_2_2_option_3',
              'label' => 'Link Website',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'pengurusan_2_2_2_option_4',
              'label' => 'Wilayah - Tiada',
              'score' => 0.0,
            ),
            4 => 
            array (
              'code' => 'pengurusan_2_2_2_option_5',
              'label' => 'Wilayah - Link Google Drive',
              'score' => 1.0,
            ),
            5 => 
            array (
              'code' => 'pengurusan_2_2_2_option_6',
              'label' => 'Wilayah - Link Website',
              'score' => 3.0,
            ),
            6 => 
            array (
              'code' => 'pengurusan_2_2_2_option_7',
              'label' => 'Negara - Tiada',
              'score' => 0.0,
            ),
            7 => 
            array (
              'code' => 'pengurusan_2_2_2_option_8',
              'label' => 'Negara - Link Google Drive',
              'score' => 1.0,
            ),
            8 => 
            array (
              'code' => 'pengurusan_2_2_2_option_9',
              'label' => 'Negara - Link Website',
              'score' => 3.0,
            ),
            9 => 
            array (
              'code' => 'pengurusan_2_2_2_option_10',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'pengurusan_2_2_3' => 
        array (
          'code' => '2.2.3',
          'question' => 'Senaraikan wakil dari PTJ/individu yang terpilih dalam badan pemerintahan tertinggi universiti dari kalangan staf',
          'max' => 4.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_2_3_option_1',
              'label' => 'Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_2_3_option_2',
              'label' => 'Senarai & bukti (1 hingga 2)',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_2_3_option_3',
              'label' => 'Senarai & Bukti (> 2)',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'pengurusan_2_2_3_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'pengurusan_2_2_4' => 
        array (
          'code' => '2.2.4',
          'question' => 'Adakah PTJ memperuntukkan dana untuk program kelestarian?',
          'max' => 4.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_2_4_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_2_4_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_2_4_option_3',
              'label' => 'Ya & Bukti',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'pengurusan_2_2_4_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'pengurusan_2_3_1' => 
        array (
          'code' => '2.3.1',
          'question' => 'Nyatakan garis panduan berhubung pengurusan fasiliti yang digunakan di PTJ (contohnya seperti dokumen garis panduan, terma rujukan, pekeliling umum, surat rasmi, dll)',
          'max' => 4.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_3_1_option_1',
              'label' => 'Tanpa bukti',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_3_1_option_2',
              'label' => 'Bukti (Tanpa pengesahan)',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_3_1_option_3',
              'label' => 'Bukti (Dgn Pengesahan)',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'pengurusan_2_3_1_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'pengurusan_2_3_2' => 
        array (
          'code' => '2.3.2',
          'question' => 'Kemukakan bentuk penilaian pengurusan fasiliti bagi tujuan kelestarian. (Cth: Audit / Laporan Berkala / Laporan Tahunan',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_3_2_option_1',
              'label' => 'Tiada bukti',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_3_2_option_2',
              'label' => 'Ada audit, laporan, berkala dan laporan tahunan',
              'score' => 2.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_3_2_option_3',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'pengurusan_2_4_1' => 
        array (
          'code' => '2.4.1',
          'question' => 'Adakah PTJ mempunyai pelan dan manual pencegahan bencana?',
          'max' => 2.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_4_1_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_4_1_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_4_1_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
          ),
        ),
        'pengurusan_2_4_2' => 
        array (
          'code' => '2.4.2',
          'question' => 'Adakah PTJ mengadakan latihan kecemasan dengan semua staf/pelajar pada setiap tahun dan menerangkan kaedah persediaan menghadapi bencana?',
          'max' => 2.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_4_2_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_4_2_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_4_2_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
          ),
        ),
        'pengurusan_2_4_3' => 
        array (
          'code' => '2.4.3',
          'question' => 'Adakah fakulti mempunyai kerjasama dengan pihak luar (seperti NGO atau organisasi kelestarian) untuk meningkatkan keberkesanan pengurusan risiko kelestarian?',
          'max' => 2.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_4_3_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_4_3_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_4_3_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
          ),
        ),
        'pengurusan_2_4_4' => 
        array (
          'code' => '2.4.4',
          'question' => 'Adakah PTJ mengambil kira sistem sokongan perubatan semasa bencana dengan kerjasama organisasi?',
          'max' => 2.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_4_4_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_4_4_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_4_4_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
          ),
        ),
        'pengurusan_2_4_5' => 
        array (
          'code' => '2.4.5',
          'question' => 'Senaraikan  kempen / taklimat / promosi / aktiviti / program yang dianjurkan berkaitan pengurusan risiko/pelan bencana melibatkan NGO.',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_4_5_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_4_5_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_4_5_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'pengurusan_2_4_5_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
            4 => 
            array (
              'code' => 'pengurusan_2_4_5_option_5',
              'label' => 'Penerangan - JUMLAH MARKAH',
              'score' => 0.0,
            ),
          ),
        ),
      ),
      'marking_code_map' => 
      array (
        '2.1.1' => 
        array (
          'code' => '2.1.1',
          'question' => 'Adakah organisasi anda mempunyai jawatankuasa tetap dan/atau penyelaras kelestarian di peringkat PTJ? (cth : carta organisasi, jawatankuasa dll)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_1_1_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_1_1_option_2',
              'label' => 'Ya & Bukti Organisasi - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_1_1_option_3',
              'label' => 'Ya & Bukti Organisasi - Link Website',
              'score' => 3.0,
            ),
          ),
        ),
        '2.1.2' => 
        array (
          'code' => '2.1.2',
          'question' => 'Polisi Kelestarian UTM perlu diambil kira dalam perancangan PTJ.
Adakah PTJ/Pejabat/Unit/Bahagian mengambilkira polisi kelestarian UTM?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_1_2_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_1_2_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_1_2_option_3',
              'label' => 'Ya dengan bukti yang dipamerkan dengan jelas',
              'score' => 3.0,
            ),
          ),
        ),
        '2.2.1' => 
        array (
          'code' => '2.2.1',
          'question' => 'Senaraikan perlaksanaan berkaitan inisiatif kelestarian bagi menyokong pelan tindakan di peringkat PTJ  atau UTM dengan mengemukakan bukti',
          'max' => 13.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_2_1_option_1',
              'label' => 'UTM: 1 perlaksanaan inisiatif - Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_2_1_option_2',
              'label' => 'Link Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_2_1_option_3',
              'label' => 'Link Website',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'pengurusan_2_2_1_option_4',
              'label' => 'Negeri: 1 perlaksanaan inisiatif - Tiada',
              'score' => 0.0,
            ),
            4 => 
            array (
              'code' => 'pengurusan_2_2_1_option_5',
              'label' => 'Negeri: 1 perlaksanaan inisiatif - Link Google Drive',
              'score' => 1.0,
            ),
            5 => 
            array (
              'code' => 'pengurusan_2_2_1_option_6',
              'label' => 'Negeri: 1 perlaksanaan inisiatif - Link Website',
              'score' => 3.0,
            ),
            6 => 
            array (
              'code' => 'pengurusan_2_2_1_option_7',
              'label' => 'Nasional : 1 perlaksanaan inisiatif - Tiada',
              'score' => 0.0,
            ),
            7 => 
            array (
              'code' => 'pengurusan_2_2_1_option_8',
              'label' => 'Nasional : 1 perlaksanaan inisiatif - Link Google Drive',
              'score' => 1.0,
            ),
            8 => 
            array (
              'code' => 'pengurusan_2_2_1_option_9',
              'label' => 'Nasional : 1 perlaksanaan inisiatif - Link Website',
              'score' => 3.0,
            ),
            9 => 
            array (
              'code' => 'pengurusan_2_2_1_option_10',
              'label' => 'Antarabangsa : 1 perlaksanaan inisiatif - Tiada',
              'score' => 0.0,
            ),
            10 => 
            array (
              'code' => 'pengurusan_2_2_1_option_11',
              'label' => 'Antarabangsa : 1 perlaksanaan inisiatif - Link Google Drive',
              'score' => 1.0,
            ),
            11 => 
            array (
              'code' => 'pengurusan_2_2_1_option_12',
              'label' => 'Antarabangsa : 1 perlaksanaan inisiatif - Link Website',
              'score' => 3.0,
            ),
            12 => 
            array (
              'code' => 'pengurusan_2_2_1_option_13',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '2.2.2' => 
        array (
          'code' => '2.2.2',
          'question' => 'Sumbangan PTJ/individu terhadap impak kelestarian 
Memberi nasihat pakar khusus kepada kerajaan tempatan, wilayah atau negara (contohnya melalui panduan dasar, penyertaan dalam jawatankuasa, penyediaan bukti)',
          'max' => 10.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_2_2_option_1',
              'label' => 'Kerajaan tempatan/persekutuan - Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_2_2_option_2',
              'label' => 'Link Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_2_2_option_3',
              'label' => 'Link Website',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'pengurusan_2_2_2_option_4',
              'label' => 'Wilayah - Tiada',
              'score' => 0.0,
            ),
            4 => 
            array (
              'code' => 'pengurusan_2_2_2_option_5',
              'label' => 'Wilayah - Link Google Drive',
              'score' => 1.0,
            ),
            5 => 
            array (
              'code' => 'pengurusan_2_2_2_option_6',
              'label' => 'Wilayah - Link Website',
              'score' => 3.0,
            ),
            6 => 
            array (
              'code' => 'pengurusan_2_2_2_option_7',
              'label' => 'Negara - Tiada',
              'score' => 0.0,
            ),
            7 => 
            array (
              'code' => 'pengurusan_2_2_2_option_8',
              'label' => 'Negara - Link Google Drive',
              'score' => 1.0,
            ),
            8 => 
            array (
              'code' => 'pengurusan_2_2_2_option_9',
              'label' => 'Negara - Link Website',
              'score' => 3.0,
            ),
            9 => 
            array (
              'code' => 'pengurusan_2_2_2_option_10',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '2.2.3' => 
        array (
          'code' => '2.2.3',
          'question' => 'Senaraikan wakil dari PTJ/individu yang terpilih dalam badan pemerintahan tertinggi universiti dari kalangan staf',
          'max' => 4.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_2_3_option_1',
              'label' => 'Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_2_3_option_2',
              'label' => 'Senarai & bukti (1 hingga 2)',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_2_3_option_3',
              'label' => 'Senarai & Bukti (> 2)',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'pengurusan_2_2_3_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '2.2.4' => 
        array (
          'code' => '2.2.4',
          'question' => 'Adakah PTJ memperuntukkan dana untuk program kelestarian?',
          'max' => 4.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_2_4_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_2_4_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_2_4_option_3',
              'label' => 'Ya & Bukti',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'pengurusan_2_2_4_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '2.3.1' => 
        array (
          'code' => '2.3.1',
          'question' => 'Nyatakan garis panduan berhubung pengurusan fasiliti yang digunakan di PTJ (contohnya seperti dokumen garis panduan, terma rujukan, pekeliling umum, surat rasmi, dll)',
          'max' => 4.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_3_1_option_1',
              'label' => 'Tanpa bukti',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_3_1_option_2',
              'label' => 'Bukti (Tanpa pengesahan)',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_3_1_option_3',
              'label' => 'Bukti (Dgn Pengesahan)',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'pengurusan_2_3_1_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '2.3.2' => 
        array (
          'code' => '2.3.2',
          'question' => 'Kemukakan bentuk penilaian pengurusan fasiliti bagi tujuan kelestarian. (Cth: Audit / Laporan Berkala / Laporan Tahunan',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_3_2_option_1',
              'label' => 'Tiada bukti',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_3_2_option_2',
              'label' => 'Ada audit, laporan, berkala dan laporan tahunan',
              'score' => 2.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_3_2_option_3',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '2.4.1' => 
        array (
          'code' => '2.4.1',
          'question' => 'Adakah PTJ mempunyai pelan dan manual pencegahan bencana?',
          'max' => 2.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_4_1_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_4_1_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_4_1_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
          ),
        ),
        '2.4.2' => 
        array (
          'code' => '2.4.2',
          'question' => 'Adakah PTJ mengadakan latihan kecemasan dengan semua staf/pelajar pada setiap tahun dan menerangkan kaedah persediaan menghadapi bencana?',
          'max' => 2.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_4_2_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_4_2_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_4_2_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
          ),
        ),
        '2.4.3' => 
        array (
          'code' => '2.4.3',
          'question' => 'Adakah fakulti mempunyai kerjasama dengan pihak luar (seperti NGO atau organisasi kelestarian) untuk meningkatkan keberkesanan pengurusan risiko kelestarian?',
          'max' => 2.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_4_3_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_4_3_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_4_3_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
          ),
        ),
        '2.4.4' => 
        array (
          'code' => '2.4.4',
          'question' => 'Adakah PTJ mengambil kira sistem sokongan perubatan semasa bencana dengan kerjasama organisasi?',
          'max' => 2.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_4_4_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_4_4_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_4_4_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
          ),
        ),
        '2.4.5' => 
        array (
          'code' => '2.4.5',
          'question' => 'Senaraikan  kempen / taklimat / promosi / aktiviti / program yang dianjurkan berkaitan pengurusan risiko/pelan bencana melibatkan NGO.',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pengurusan_2_4_5_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pengurusan_2_4_5_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pengurusan_2_4_5_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'pengurusan_2_4_5_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
            4 => 
            array (
              'code' => 'pengurusan_2_4_5_option_5',
              'label' => 'Penerangan - JUMLAH MARKAH',
              'score' => 0.0,
            ),
          ),
        ),
      ),
      'max' => 55.0,
    ),
    'pendidikan' => 
    array (
      'order' => 3,
      'label' => 'BAHAGIAN 3: PENDIDIKAN & INOVASI (P & I)',
      'subsections' => 
      array (
        '3.1 PENDIDIKAN' => 
        array (
        ),
        '3.1.1 Kurikulum dan Latihan' => 
        array (
          '3.1.1.1' => 
          array (
            'code' => '3.1.1.1',
            'question' => 'Senaraikan kursus/modul menerapkan elemen berkaitan SDG dan kelestarian (Cth: latihan, kod kursus, modul dan laian-lain)',
            'max' => 5.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'pendidikan_3_1_1_1_option_1',
                'label' => 'Tiada - Tiada',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'pendidikan_3_1_1_1_option_2',
                'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'pendidikan_3_1_1_1_option_3',
                'label' => 'Kurang daripada 5 & Bukti - Kurang daripada 5 & Bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'pendidikan_3_1_1_1_option_4',
                'label' => '6 - 10 kursus/modul & Bukti - 6 - 10 kursus/modul & Bukti',
                'score' => 3.0,
              ),
              4 => 
              array (
                'code' => 'pendidikan_3_1_1_1_option_5',
                'label' => 'Lebih daripada 10 & Bukti - Lebih daripada 10 & Bukti',
                'score' => 4.0,
              ),
              5 => 
              array (
                'code' => 'pendidikan_3_1_1_1_option_6',
                'label' => 'Penerangan - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '3.1.1.2' => 
          array (
            'code' => '3.1.1.2',
            'question' => 'Adakah fakulti menganjurkan program pendidikan atau latihan kepada komuniti luar yang berkaitan dengan kelestarian?',
            'max' => 2.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'pendidikan_3_1_1_2_option_1',
                'label' => 'Tidak - Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'pendidikan_3_1_1_2_option_2',
                'label' => 'Ya & Bukti - Ya & Bukti',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'pendidikan_3_1_1_2_option_3',
                'label' => 'Penerangan - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
        ),
        '3.1.2 Keterlihatan dan Kesedaran/Visibility and Awareness' => 
        array (
          '3.1.2.1' => 
          array (
            'code' => '3.1.2.1',
            'question' => 'Penulisan melibatkan SDG (Cth: UTM NewsHub/Buletin/majalah PTJ/rencana, artikel, cerpen, buku, jurnal, laporan, tajuk buku, buletin, poster, konvensyen antara kolej dan universiti)

Penerbitkan laporan kemajuan SDG

1. SDG 1
2. SDG 2
3. SDG 3
4. SDG 4
5. SDG 5
6. SDG 6
7. SDG 7 
8. SDG 8
9. SDG 9 
10. SDG 10
11. SDG 11
12. SDG 12
13. SDG 13
14. SDG 14
15. SDG 15
16. SDG 16
17. SDG 17',
            'max' => 11.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'pendidikan_3_1_2_1_option_1',
                'label' => 'Tiada - Tiada',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'pendidikan_3_1_2_1_option_2',
                'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'pendidikan_3_1_2_1_option_3',
                'label' => 'Kurang daripada 5 & Bukti - Kurang daripada 5 & Bukti',
                'score' => 5.0,
              ),
              3 => 
              array (
                'code' => 'pendidikan_3_1_2_1_option_4',
                'label' => '6 - 10 penerbitan & Bukti - 6 - 10 penerbitan & Bukti',
                'score' => 7.0,
              ),
              4 => 
              array (
                'code' => 'pendidikan_3_1_2_1_option_5',
                'label' => 'Lebih daripada 10 & Bukti - Lebih daripada 10 & Bukti',
                'score' => 10.0,
              ),
              5 => 
              array (
                'code' => 'pendidikan_3_1_2_1_option_6',
                'label' => 'Penerangan - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '3.1.2.2' => 
          array (
            'code' => '3.1.2.2',
            'question' => 'Senaraikan hebahan digital bagi mempromosikan perlaksanaan inisiatif kelestarian di PTJ anda yang berpandukan SDG dan UTM Sustainability Blueprint 2030 (laman sesawang, media sosial atau emel secara online) mengenai kelestarian.',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'pendidikan_3_1_2_2_option_1',
                'label' => 'Tiada - Tiada',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'pendidikan_3_1_2_2_option_2',
                'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'pendidikan_3_1_2_2_option_3',
                'label' => 'Ada senarai dengan bukti - Ada senarai dengan bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'pendidikan_3_1_2_2_option_4',
                'label' => 'Penerangan - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '3.1.2.3' => 
          array (
            'code' => '3.1.2.3',
            'question' => 'PTJ bekerjasama dengan NGO berkaitan SDGs melalui program sukarelawan pelajar, program penyelidikan dan pembangunan sumber pendidikan',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'pendidikan_3_1_2_3_option_1',
                'label' => 'Tidak - Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'pendidikan_3_1_2_3_option_2',
                'label' => 'Ya & Bukti - Ya & Bukti',
                'score' => 2.0,
              ),
              2 => 
              array (
                'code' => 'pendidikan_3_1_2_3_option_3',
                'label' => 'Penerangan - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
        ),
        '3.2 INOVASI' => 
        array (
        ),
        '3.2.1 Makmal hidup (Living Lab) / Synergy' => 
        array (
          '3.2.1.1' => 
          array (
            'code' => '3.2.1.1',
            'question' => 'Senaraikan inisiatif / program / aktiviti kelestarian di peringkat PTJ yang menggunakan konsep makmal hidup?

Senarai Living Lab :
1) Arked Lestari / Sustainable Arcade
2) Pejabat Hijau / Green Office
3) Pengurusan Tenaga Lestari / Sustainable Energy Management
4) Pusat Bio Recycle / Bio Recycle Centre
5) Sekolah Hijau / Green School
6) Komuniti Hijau / Green Community
7) Pengangkutan Lestari / Sustainable Transport
8) Biodiversiti Kampus / Campus Biodiversity',
            'max' => 6.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'pendidikan_3_2_1_1_option_1',
                'label' => 'Tiada - Tiada',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'pendidikan_3_2_1_1_option_2',
                'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'pendidikan_3_2_1_1_option_3',
                'label' => 'Kurang daripada 2 - Kurang daripada 2',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'pendidikan_3_2_1_1_option_4',
                'label' => '3 - 5 Inisiatif - 3 - 5 Inisiatif',
                'score' => 3.0,
              ),
              4 => 
              array (
                'code' => 'pendidikan_3_2_1_1_option_5',
                'label' => 'Lebih daripada 5 - Lebih daripada 5',
                'score' => 5.0,
              ),
              5 => 
              array (
                'code' => 'pendidikan_3_2_1_1_option_6',
                'label' => 'Penerangan - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '3.2.1.2' => 
          array (
            'code' => '3.2.1.2',
            'question' => 'Adakah fakulti menyediakan peluang pembelajaran praktikal dan penyelidikan yang menyokong inovasi dan kelestarian dalam konteks SDG?',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'pendidikan_3_2_1_2_option_1',
                'label' => 'Tidak - Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'pendidikan_3_2_1_2_option_2',
                'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'pendidikan_3_2_1_2_option_3',
                'label' => 'Ya & Bukti - Ya & Bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'pendidikan_3_2_1_2_option_4',
                'label' => 'Penerangan - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
        ),
        '3.2.2 Libatsama Sumbangan Penyelidikan dan Inovasi' => 
        array (
          '3.2.2.1' => 
          array (
            'code' => '3.2.2.1',
            'question' => 'Adakah pihak PTJ terlibat dengan program / penyelidikan dan inovasi kelestarian bersenergi bersama PTJ lain/komuniti/industri/agensi lain/NGO.',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'pendidikan_3_2_2_1_option_1',
                'label' => 'Tidak - Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'pendidikan_3_2_2_1_option_2',
                'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'pendidikan_3_2_2_1_option_3',
                'label' => 'Ya & Bukti - Ya & Bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'pendidikan_3_2_2_1_option_4',
                'label' => 'Penerangan - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '3.2.2.2' => 
          array (
            'code' => '3.2.2.2',
            'question' => 'Adakah fakulti menganjurkan program pendidikan atau latihan kepada komuniti luar yang berkaitan dengan kelestarian?',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'pendidikan_3_2_2_2_option_1',
                'label' => 'Tidak - Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'pendidikan_3_2_2_2_option_2',
                'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'pendidikan_3_2_2_2_option_3',
                'label' => 'Ya & Bukti - Ya & Bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'pendidikan_3_2_2_2_option_4',
                'label' => 'Penerangan - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '3.2.2.3' => 
          array (
            'code' => '3.2.2.3',
            'question' => 'Bagaimana fakulti menyumbang kepada pengembangan kapasiti kelestarian dalam kalangan pelajar? 
(Contoh: mentoring/program pelajar duta hijau/ Persatuan Pelajar Fakulti/Program Kelestarian)',
            'max' => 5.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'pendidikan_3_2_2_3_option_1',
                'label' => 'Tidak - Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'pendidikan_3_2_2_3_option_2',
                'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'pendidikan_3_2_2_3_option_3',
                'label' => 'Ya & Bukti - Ya & Bukti',
                'score' => 4.0,
              ),
              3 => 
              array (
                'code' => 'pendidikan_3_2_2_3_option_4',
                'label' => 'Penerangan - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '3.2.2.4' => 
          array (
            'code' => '3.2.2.4',
            'question' => 'Adakah fakulti anda menggunakan teknologi pintar 
Contoh simulasi, aplikasi AR/VR untuk meningkatkan pembelajaran berkaitan kelestarian',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'pendidikan_3_2_2_4_option_1',
                'label' => 'Tidak - Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'pendidikan_3_2_2_4_option_2',
                'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'pendidikan_3_2_2_4_option_3',
                'label' => 'Ya & Bukti - Ya & Bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'pendidikan_3_2_2_4_option_4',
                'label' => 'Penerangan - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '3.2.2.5' => 
          array (
            'code' => '3.2.2.5',
            'question' => 'Apakah inisiatif pendidikan yang diambil oleh fakulti untuk meningkatkan kesedaran dan pemahaman pelajar mengenai SDG?',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'pendidikan_3_2_2_5_option_1',
                'label' => 'Tidak - Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'pendidikan_3_2_2_5_option_2',
                'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'pendidikan_3_2_2_5_option_3',
                'label' => 'Ya & Bukti - Ya & Bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'pendidikan_3_2_2_5_option_4',
                'label' => 'Penerangan - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
        ),
      ),
      'indicators' => 
      array (
        'pendidikan_3_1_1_1' => 
        array (
          'code' => '3.1.1.1',
          'question' => 'Senaraikan kursus/modul menerapkan elemen berkaitan SDG dan kelestarian (Cth: latihan, kod kursus, modul dan laian-lain)',
          'max' => 5.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pendidikan_3_1_1_1_option_1',
              'label' => 'Tiada - Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pendidikan_3_1_1_1_option_2',
              'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pendidikan_3_1_1_1_option_3',
              'label' => 'Kurang daripada 5 & Bukti - Kurang daripada 5 & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'pendidikan_3_1_1_1_option_4',
              'label' => '6 - 10 kursus/modul & Bukti - 6 - 10 kursus/modul & Bukti',
              'score' => 3.0,
            ),
            4 => 
            array (
              'code' => 'pendidikan_3_1_1_1_option_5',
              'label' => 'Lebih daripada 10 & Bukti - Lebih daripada 10 & Bukti',
              'score' => 4.0,
            ),
            5 => 
            array (
              'code' => 'pendidikan_3_1_1_1_option_6',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'pendidikan_3_1_1_2' => 
        array (
          'code' => '3.1.1.2',
          'question' => 'Adakah fakulti menganjurkan program pendidikan atau latihan kepada komuniti luar yang berkaitan dengan kelestarian?',
          'max' => 2.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pendidikan_3_1_1_2_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pendidikan_3_1_1_2_option_2',
              'label' => 'Ya & Bukti - Ya & Bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pendidikan_3_1_1_2_option_3',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'pendidikan_3_1_2_1' => 
        array (
          'code' => '3.1.2.1',
          'question' => 'Penulisan melibatkan SDG (Cth: UTM NewsHub/Buletin/majalah PTJ/rencana, artikel, cerpen, buku, jurnal, laporan, tajuk buku, buletin, poster, konvensyen antara kolej dan universiti)

Penerbitkan laporan kemajuan SDG

1. SDG 1
2. SDG 2
3. SDG 3
4. SDG 4
5. SDG 5
6. SDG 6
7. SDG 7 
8. SDG 8
9. SDG 9 
10. SDG 10
11. SDG 11
12. SDG 12
13. SDG 13
14. SDG 14
15. SDG 15
16. SDG 16
17. SDG 17',
          'max' => 11.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pendidikan_3_1_2_1_option_1',
              'label' => 'Tiada - Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pendidikan_3_1_2_1_option_2',
              'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pendidikan_3_1_2_1_option_3',
              'label' => 'Kurang daripada 5 & Bukti - Kurang daripada 5 & Bukti',
              'score' => 5.0,
            ),
            3 => 
            array (
              'code' => 'pendidikan_3_1_2_1_option_4',
              'label' => '6 - 10 penerbitan & Bukti - 6 - 10 penerbitan & Bukti',
              'score' => 7.0,
            ),
            4 => 
            array (
              'code' => 'pendidikan_3_1_2_1_option_5',
              'label' => 'Lebih daripada 10 & Bukti - Lebih daripada 10 & Bukti',
              'score' => 10.0,
            ),
            5 => 
            array (
              'code' => 'pendidikan_3_1_2_1_option_6',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'pendidikan_3_1_2_2' => 
        array (
          'code' => '3.1.2.2',
          'question' => 'Senaraikan hebahan digital bagi mempromosikan perlaksanaan inisiatif kelestarian di PTJ anda yang berpandukan SDG dan UTM Sustainability Blueprint 2030 (laman sesawang, media sosial atau emel secara online) mengenai kelestarian.',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pendidikan_3_1_2_2_option_1',
              'label' => 'Tiada - Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pendidikan_3_1_2_2_option_2',
              'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pendidikan_3_1_2_2_option_3',
              'label' => 'Ada senarai dengan bukti - Ada senarai dengan bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'pendidikan_3_1_2_2_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'pendidikan_3_1_2_3' => 
        array (
          'code' => '3.1.2.3',
          'question' => 'PTJ bekerjasama dengan NGO berkaitan SDGs melalui program sukarelawan pelajar, program penyelidikan dan pembangunan sumber pendidikan',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pendidikan_3_1_2_3_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pendidikan_3_1_2_3_option_2',
              'label' => 'Ya & Bukti - Ya & Bukti',
              'score' => 2.0,
            ),
            2 => 
            array (
              'code' => 'pendidikan_3_1_2_3_option_3',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'pendidikan_3_2_1_1' => 
        array (
          'code' => '3.2.1.1',
          'question' => 'Senaraikan inisiatif / program / aktiviti kelestarian di peringkat PTJ yang menggunakan konsep makmal hidup?

Senarai Living Lab :
1) Arked Lestari / Sustainable Arcade
2) Pejabat Hijau / Green Office
3) Pengurusan Tenaga Lestari / Sustainable Energy Management
4) Pusat Bio Recycle / Bio Recycle Centre
5) Sekolah Hijau / Green School
6) Komuniti Hijau / Green Community
7) Pengangkutan Lestari / Sustainable Transport
8) Biodiversiti Kampus / Campus Biodiversity',
          'max' => 6.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pendidikan_3_2_1_1_option_1',
              'label' => 'Tiada - Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pendidikan_3_2_1_1_option_2',
              'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pendidikan_3_2_1_1_option_3',
              'label' => 'Kurang daripada 2 - Kurang daripada 2',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'pendidikan_3_2_1_1_option_4',
              'label' => '3 - 5 Inisiatif - 3 - 5 Inisiatif',
              'score' => 3.0,
            ),
            4 => 
            array (
              'code' => 'pendidikan_3_2_1_1_option_5',
              'label' => 'Lebih daripada 5 - Lebih daripada 5',
              'score' => 5.0,
            ),
            5 => 
            array (
              'code' => 'pendidikan_3_2_1_1_option_6',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'pendidikan_3_2_1_2' => 
        array (
          'code' => '3.2.1.2',
          'question' => 'Adakah fakulti menyediakan peluang pembelajaran praktikal dan penyelidikan yang menyokong inovasi dan kelestarian dalam konteks SDG?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pendidikan_3_2_1_2_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pendidikan_3_2_1_2_option_2',
              'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pendidikan_3_2_1_2_option_3',
              'label' => 'Ya & Bukti - Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'pendidikan_3_2_1_2_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'pendidikan_3_2_2_1' => 
        array (
          'code' => '3.2.2.1',
          'question' => 'Adakah pihak PTJ terlibat dengan program / penyelidikan dan inovasi kelestarian bersenergi bersama PTJ lain/komuniti/industri/agensi lain/NGO.',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pendidikan_3_2_2_1_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pendidikan_3_2_2_1_option_2',
              'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pendidikan_3_2_2_1_option_3',
              'label' => 'Ya & Bukti - Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'pendidikan_3_2_2_1_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'pendidikan_3_2_2_2' => 
        array (
          'code' => '3.2.2.2',
          'question' => 'Adakah fakulti menganjurkan program pendidikan atau latihan kepada komuniti luar yang berkaitan dengan kelestarian?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pendidikan_3_2_2_2_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pendidikan_3_2_2_2_option_2',
              'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pendidikan_3_2_2_2_option_3',
              'label' => 'Ya & Bukti - Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'pendidikan_3_2_2_2_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'pendidikan_3_2_2_3' => 
        array (
          'code' => '3.2.2.3',
          'question' => 'Bagaimana fakulti menyumbang kepada pengembangan kapasiti kelestarian dalam kalangan pelajar? 
(Contoh: mentoring/program pelajar duta hijau/ Persatuan Pelajar Fakulti/Program Kelestarian)',
          'max' => 5.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pendidikan_3_2_2_3_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pendidikan_3_2_2_3_option_2',
              'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pendidikan_3_2_2_3_option_3',
              'label' => 'Ya & Bukti - Ya & Bukti',
              'score' => 4.0,
            ),
            3 => 
            array (
              'code' => 'pendidikan_3_2_2_3_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'pendidikan_3_2_2_4' => 
        array (
          'code' => '3.2.2.4',
          'question' => 'Adakah fakulti anda menggunakan teknologi pintar 
Contoh simulasi, aplikasi AR/VR untuk meningkatkan pembelajaran berkaitan kelestarian',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pendidikan_3_2_2_4_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pendidikan_3_2_2_4_option_2',
              'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pendidikan_3_2_2_4_option_3',
              'label' => 'Ya & Bukti - Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'pendidikan_3_2_2_4_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'pendidikan_3_2_2_5' => 
        array (
          'code' => '3.2.2.5',
          'question' => 'Apakah inisiatif pendidikan yang diambil oleh fakulti untuk meningkatkan kesedaran dan pemahaman pelajar mengenai SDG?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pendidikan_3_2_2_5_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pendidikan_3_2_2_5_option_2',
              'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pendidikan_3_2_2_5_option_3',
              'label' => 'Ya & Bukti - Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'pendidikan_3_2_2_5_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
      ),
      'marking_code_map' => 
      array (
        '3.1.1.1' => 
        array (
          'code' => '3.1.1.1',
          'question' => 'Senaraikan kursus/modul menerapkan elemen berkaitan SDG dan kelestarian (Cth: latihan, kod kursus, modul dan laian-lain)',
          'max' => 5.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pendidikan_3_1_1_1_option_1',
              'label' => 'Tiada - Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pendidikan_3_1_1_1_option_2',
              'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pendidikan_3_1_1_1_option_3',
              'label' => 'Kurang daripada 5 & Bukti - Kurang daripada 5 & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'pendidikan_3_1_1_1_option_4',
              'label' => '6 - 10 kursus/modul & Bukti - 6 - 10 kursus/modul & Bukti',
              'score' => 3.0,
            ),
            4 => 
            array (
              'code' => 'pendidikan_3_1_1_1_option_5',
              'label' => 'Lebih daripada 10 & Bukti - Lebih daripada 10 & Bukti',
              'score' => 4.0,
            ),
            5 => 
            array (
              'code' => 'pendidikan_3_1_1_1_option_6',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '3.1.1.2' => 
        array (
          'code' => '3.1.1.2',
          'question' => 'Adakah fakulti menganjurkan program pendidikan atau latihan kepada komuniti luar yang berkaitan dengan kelestarian?',
          'max' => 2.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pendidikan_3_1_1_2_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pendidikan_3_1_1_2_option_2',
              'label' => 'Ya & Bukti - Ya & Bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pendidikan_3_1_1_2_option_3',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '3.1.2.1' => 
        array (
          'code' => '3.1.2.1',
          'question' => 'Penulisan melibatkan SDG (Cth: UTM NewsHub/Buletin/majalah PTJ/rencana, artikel, cerpen, buku, jurnal, laporan, tajuk buku, buletin, poster, konvensyen antara kolej dan universiti)

Penerbitkan laporan kemajuan SDG

1. SDG 1
2. SDG 2
3. SDG 3
4. SDG 4
5. SDG 5
6. SDG 6
7. SDG 7 
8. SDG 8
9. SDG 9 
10. SDG 10
11. SDG 11
12. SDG 12
13. SDG 13
14. SDG 14
15. SDG 15
16. SDG 16
17. SDG 17',
          'max' => 11.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pendidikan_3_1_2_1_option_1',
              'label' => 'Tiada - Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pendidikan_3_1_2_1_option_2',
              'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pendidikan_3_1_2_1_option_3',
              'label' => 'Kurang daripada 5 & Bukti - Kurang daripada 5 & Bukti',
              'score' => 5.0,
            ),
            3 => 
            array (
              'code' => 'pendidikan_3_1_2_1_option_4',
              'label' => '6 - 10 penerbitan & Bukti - 6 - 10 penerbitan & Bukti',
              'score' => 7.0,
            ),
            4 => 
            array (
              'code' => 'pendidikan_3_1_2_1_option_5',
              'label' => 'Lebih daripada 10 & Bukti - Lebih daripada 10 & Bukti',
              'score' => 10.0,
            ),
            5 => 
            array (
              'code' => 'pendidikan_3_1_2_1_option_6',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '3.1.2.2' => 
        array (
          'code' => '3.1.2.2',
          'question' => 'Senaraikan hebahan digital bagi mempromosikan perlaksanaan inisiatif kelestarian di PTJ anda yang berpandukan SDG dan UTM Sustainability Blueprint 2030 (laman sesawang, media sosial atau emel secara online) mengenai kelestarian.',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pendidikan_3_1_2_2_option_1',
              'label' => 'Tiada - Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pendidikan_3_1_2_2_option_2',
              'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pendidikan_3_1_2_2_option_3',
              'label' => 'Ada senarai dengan bukti - Ada senarai dengan bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'pendidikan_3_1_2_2_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '3.1.2.3' => 
        array (
          'code' => '3.1.2.3',
          'question' => 'PTJ bekerjasama dengan NGO berkaitan SDGs melalui program sukarelawan pelajar, program penyelidikan dan pembangunan sumber pendidikan',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pendidikan_3_1_2_3_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pendidikan_3_1_2_3_option_2',
              'label' => 'Ya & Bukti - Ya & Bukti',
              'score' => 2.0,
            ),
            2 => 
            array (
              'code' => 'pendidikan_3_1_2_3_option_3',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '3.2.1.1' => 
        array (
          'code' => '3.2.1.1',
          'question' => 'Senaraikan inisiatif / program / aktiviti kelestarian di peringkat PTJ yang menggunakan konsep makmal hidup?

Senarai Living Lab :
1) Arked Lestari / Sustainable Arcade
2) Pejabat Hijau / Green Office
3) Pengurusan Tenaga Lestari / Sustainable Energy Management
4) Pusat Bio Recycle / Bio Recycle Centre
5) Sekolah Hijau / Green School
6) Komuniti Hijau / Green Community
7) Pengangkutan Lestari / Sustainable Transport
8) Biodiversiti Kampus / Campus Biodiversity',
          'max' => 6.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pendidikan_3_2_1_1_option_1',
              'label' => 'Tiada - Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pendidikan_3_2_1_1_option_2',
              'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pendidikan_3_2_1_1_option_3',
              'label' => 'Kurang daripada 2 - Kurang daripada 2',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'pendidikan_3_2_1_1_option_4',
              'label' => '3 - 5 Inisiatif - 3 - 5 Inisiatif',
              'score' => 3.0,
            ),
            4 => 
            array (
              'code' => 'pendidikan_3_2_1_1_option_5',
              'label' => 'Lebih daripada 5 - Lebih daripada 5',
              'score' => 5.0,
            ),
            5 => 
            array (
              'code' => 'pendidikan_3_2_1_1_option_6',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '3.2.1.2' => 
        array (
          'code' => '3.2.1.2',
          'question' => 'Adakah fakulti menyediakan peluang pembelajaran praktikal dan penyelidikan yang menyokong inovasi dan kelestarian dalam konteks SDG?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pendidikan_3_2_1_2_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pendidikan_3_2_1_2_option_2',
              'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pendidikan_3_2_1_2_option_3',
              'label' => 'Ya & Bukti - Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'pendidikan_3_2_1_2_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '3.2.2.1' => 
        array (
          'code' => '3.2.2.1',
          'question' => 'Adakah pihak PTJ terlibat dengan program / penyelidikan dan inovasi kelestarian bersenergi bersama PTJ lain/komuniti/industri/agensi lain/NGO.',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pendidikan_3_2_2_1_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pendidikan_3_2_2_1_option_2',
              'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pendidikan_3_2_2_1_option_3',
              'label' => 'Ya & Bukti - Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'pendidikan_3_2_2_1_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '3.2.2.2' => 
        array (
          'code' => '3.2.2.2',
          'question' => 'Adakah fakulti menganjurkan program pendidikan atau latihan kepada komuniti luar yang berkaitan dengan kelestarian?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pendidikan_3_2_2_2_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pendidikan_3_2_2_2_option_2',
              'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pendidikan_3_2_2_2_option_3',
              'label' => 'Ya & Bukti - Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'pendidikan_3_2_2_2_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '3.2.2.3' => 
        array (
          'code' => '3.2.2.3',
          'question' => 'Bagaimana fakulti menyumbang kepada pengembangan kapasiti kelestarian dalam kalangan pelajar? 
(Contoh: mentoring/program pelajar duta hijau/ Persatuan Pelajar Fakulti/Program Kelestarian)',
          'max' => 5.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pendidikan_3_2_2_3_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pendidikan_3_2_2_3_option_2',
              'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pendidikan_3_2_2_3_option_3',
              'label' => 'Ya & Bukti - Ya & Bukti',
              'score' => 4.0,
            ),
            3 => 
            array (
              'code' => 'pendidikan_3_2_2_3_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '3.2.2.4' => 
        array (
          'code' => '3.2.2.4',
          'question' => 'Adakah fakulti anda menggunakan teknologi pintar 
Contoh simulasi, aplikasi AR/VR untuk meningkatkan pembelajaran berkaitan kelestarian',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pendidikan_3_2_2_4_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pendidikan_3_2_2_4_option_2',
              'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pendidikan_3_2_2_4_option_3',
              'label' => 'Ya & Bukti - Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'pendidikan_3_2_2_4_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '3.2.2.5' => 
        array (
          'code' => '3.2.2.5',
          'question' => 'Apakah inisiatif pendidikan yang diambil oleh fakulti untuk meningkatkan kesedaran dan pemahaman pelajar mengenai SDG?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'pendidikan_3_2_2_5_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'pendidikan_3_2_2_5_option_2',
              'label' => 'Ada senarai tetapi tiada bukti - Ada senarai tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'pendidikan_3_2_2_5_option_3',
              'label' => 'Ya & Bukti - Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'pendidikan_3_2_2_5_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
      ),
      'max' => 50.0,
    ),
    'komuniti' => 
    array (
      'order' => 4,
      'label' => 'BAHAGIAN 4: ELEMEN KOMUNITI',
      'subsections' => 
      array (
        '4.1 Kerjasama dan perkhidmatan kesihatan (SDG 3)' => 
        array (
          '4.1.1' => 
          array (
            'code' => '4.1.1',
            'question' => 'Senaraikan  program dan projek dengan komuniti setempat (termasuk program sukarelawan pelajar) untuk menambah baik atau menggalakkan kesihatan & kesejahteraan kebersihan, pemakanan, perancangan keluarga, sukan, senaman, dan topik berkaitan kesihatan dan kesejahteraan lain
i. Percuma
ii. Berbayar',
            'max' => 6.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'komuniti_4_1_1_option_1',
                'label' => 'Percuma - Tiada',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'komuniti_4_1_1_option_2',
                'label' => 'Percuma dengan bukti - Google Drive',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'komuniti_4_1_1_option_3',
                'label' => 'Percuma dengan bukti - Link Website',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'komuniti_4_1_1_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
              4 => 
              array (
                'code' => 'komuniti_4_1_1_option_5',
                'label' => 'Berbayar - Tiada',
                'score' => 0.0,
              ),
              5 => 
              array (
                'code' => 'komuniti_4_1_1_option_6',
                'label' => 'Berbayar - Berbayar dengan bukti - Google Drive',
                'score' => 1.0,
              ),
              6 => 
              array (
                'code' => 'komuniti_4_1_1_option_7',
                'label' => 'Berbayar - Berbayar dengan bukti - Link Website',
                'score' => 2.0,
              ),
              7 => 
              array (
                'code' => 'komuniti_4_1_1_option_8',
                'label' => 'Berbayar - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '4.1.2' => 
          array (
            'code' => '4.1.2',
            'question' => 'Senaraikan bentuk latihan atau pendidikan yang diberikan kepada masyarakat untuk meningkatkan pengetahuan mereka tentang cara menjaga kesihatan dan mencegah penyakit?',
            'max' => 6.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'komuniti_4_1_2_option_1',
                'label' => 'Percuma - Tiada',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'komuniti_4_1_2_option_2',
                'label' => 'Percuma dengan bukti - Google Drive',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'komuniti_4_1_2_option_3',
                'label' => 'Percuma dengan bukti - Link Website',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'komuniti_4_1_2_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
              4 => 
              array (
                'code' => 'komuniti_4_1_2_option_5',
                'label' => 'Berbayar - Tiada',
                'score' => 0.0,
              ),
              5 => 
              array (
                'code' => 'komuniti_4_1_2_option_6',
                'label' => 'Berbayar - Berbayar dengan bukti - Google Drive',
                'score' => 1.0,
              ),
              6 => 
              array (
                'code' => 'komuniti_4_1_2_option_7',
                'label' => 'Berbayar - Berbayar dengan bukti - Link Website',
                'score' => 2.0,
              ),
              7 => 
              array (
                'code' => 'komuniti_4_1_2_option_8',
                'label' => 'Berbayar - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
        ),
        '4.2 Pembelajaran sepanjang hayat (SD4)' => 
        array (
          '4.2.1' => 
          array (
            'code' => '4.2.1',
            'question' => 'Senaraikan program dan projek yang dianjurkan di universiti terbuka kepada masyarakat yang melibatkan staf dan pelajar. Cth:  bantuan kewangan/pemindahan ilmu/syarahan umum/pendidikan bersama masyarakat
i. Ad-Hoc
ii. Berdasarkan program',
            'max' => 8.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'komuniti_4_2_1_option_1',
                'label' => 'Ad Hoc - Tiada',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'komuniti_4_2_1_option_2',
                'label' => 'Ad Hoc dengan bukti - Google Drive',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'komuniti_4_2_1_option_3',
                'label' => 'Ad Hoc dengan bukti - Link Website',
                'score' => 3.0,
              ),
              3 => 
              array (
                'code' => 'komuniti_4_2_1_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
              4 => 
              array (
                'code' => 'komuniti_4_2_1_option_5',
                'label' => 'Berbayar - Tiada',
                'score' => 0.0,
              ),
              5 => 
              array (
                'code' => 'komuniti_4_2_1_option_6',
                'label' => 'Berbayar - Berbayar dengan bukti - Google Drive',
                'score' => 1.0,
              ),
              6 => 
              array (
                'code' => 'komuniti_4_2_1_option_7',
                'label' => 'Berbayar - Berbayar dengan bukti - Link Website',
                'score' => 3.0,
              ),
              7 => 
              array (
                'code' => 'komuniti_4_2_1_option_8',
                'label' => 'Berbayar - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '4.2.2' => 
          array (
            'code' => '4.2.2',
            'question' => 'Apakah inisiatif fakulti untuk menyokong pelajar atau staf dalam pembangunan profesional melalui program pembelajaran berterusan?
Contoh : Laporan kursus pembangunan profesional / Pensijilan',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'komuniti_4_2_2_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'komuniti_4_2_2_option_2',
                'label' => 'Ya',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'komuniti_4_2_2_option_3',
                'label' => 'Ya & Bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'komuniti_4_2_2_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '4.2.3' => 
          array (
            'code' => '4.2.3',
            'question' => 'Adakah fakulti menjalankan program pembelajaran dalam talian atau hibrid untuk memudahkan staf dan pelajar belajar secara fleksibel?

Contoh Data platform e-pembelajaran yang digunakan/Statik Bilangan Kursus atau modul dalam talian',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'komuniti_4_2_3_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'komuniti_4_2_3_option_2',
                'label' => 'Ya',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'komuniti_4_2_3_option_3',
                'label' => 'Ya & Bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'komuniti_4_2_3_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
        ),
        '4.3 Pendidikan Air dan Tenaga' => 
        array (
          '4.3.1' => 
          array (
            'code' => '4.3.1',
            'question' => 'Adakah fakulti menggunakan pendekatan pintar (smart systems) untuk memantau penggunaan tenaga atau sumber lain?',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'komuniti_4_3_1_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'komuniti_4_3_1_option_2',
                'label' => 'Ya',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'komuniti_4_3_1_option_3',
                'label' => 'Ya & Bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'komuniti_4_3_1_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '4.3.2' => 
          array (
            'code' => '4.3.2',
            'question' => 'Adakah fakulti mempunyai program atau inisiatif yang mendidik pelajar dan staf mengenai penggunaan air dan tenaga secara mampan?',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'komuniti_4_3_2_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'komuniti_4_3_2_option_2',
                'label' => 'Ya',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'komuniti_4_3_2_option_3',
                'label' => 'Ya & Bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'komuniti_4_3_2_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '4.3.3' => 
          array (
            'code' => '4.3.3',
            'question' => 'Apakah langkah-langkah yang diambil oleh fakulti untuk meningkatkan kesedaran mengenai penggunaan air dan tenaga yang cekap dalam kalangan pelajar dan staf?',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'komuniti_4_3_3_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'komuniti_4_3_3_option_2',
                'label' => 'Ya',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'komuniti_4_3_3_option_3',
                'label' => 'Ya & Bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'komuniti_4_3_3_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
        ),
        '4.4 Mengekalkan ekosistem tempatan' => 
        array (
          '4.4.1' => 
          array (
            'code' => '4.4.1',
            'question' => 'Apakah inisiatif yang dilakukan oleh fakulti untuk melibatkan pelajar dan staf dalam pemuliharaan alam sekitar, seperti penanaman pokok, pembersihan alam sekitar atau projek pengurusan sisa?',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'komuniti_4_4_1_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'komuniti_4_4_1_option_2',
                'label' => 'Ya',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'komuniti_4_4_1_option_3',
                'label' => 'Ya & Bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'komuniti_4_4_1_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '4.4.2' => 
          array (
            'code' => '4.4.2',
            'question' => 'Adakah PTJ bekerjasama dengan masyarakat setempat melalui usaha mengekalkan ekosistem tanah (biodiversiti)',
            'max' => 2.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'komuniti_4_4_2_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'komuniti_4_4_2_option_2',
                'label' => 'Ya',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'komuniti_4_4_2_option_3',
                'label' => 'Ya & Bukti',
                'score' => 2.0,
              ),
            ),
          ),
        ),
      ),
      'indicators' => 
      array (
        'komuniti_4_1_1' => 
        array (
          'code' => '4.1.1',
          'question' => 'Senaraikan  program dan projek dengan komuniti setempat (termasuk program sukarelawan pelajar) untuk menambah baik atau menggalakkan kesihatan & kesejahteraan kebersihan, pemakanan, perancangan keluarga, sukan, senaman, dan topik berkaitan kesihatan dan kesejahteraan lain
i. Percuma
ii. Berbayar',
          'max' => 6.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'komuniti_4_1_1_option_1',
              'label' => 'Percuma - Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'komuniti_4_1_1_option_2',
              'label' => 'Percuma dengan bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'komuniti_4_1_1_option_3',
              'label' => 'Percuma dengan bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'komuniti_4_1_1_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
            4 => 
            array (
              'code' => 'komuniti_4_1_1_option_5',
              'label' => 'Berbayar - Tiada',
              'score' => 0.0,
            ),
            5 => 
            array (
              'code' => 'komuniti_4_1_1_option_6',
              'label' => 'Berbayar - Berbayar dengan bukti - Google Drive',
              'score' => 1.0,
            ),
            6 => 
            array (
              'code' => 'komuniti_4_1_1_option_7',
              'label' => 'Berbayar - Berbayar dengan bukti - Link Website',
              'score' => 2.0,
            ),
            7 => 
            array (
              'code' => 'komuniti_4_1_1_option_8',
              'label' => 'Berbayar - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'komuniti_4_1_2' => 
        array (
          'code' => '4.1.2',
          'question' => 'Senaraikan bentuk latihan atau pendidikan yang diberikan kepada masyarakat untuk meningkatkan pengetahuan mereka tentang cara menjaga kesihatan dan mencegah penyakit?',
          'max' => 6.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'komuniti_4_1_2_option_1',
              'label' => 'Percuma - Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'komuniti_4_1_2_option_2',
              'label' => 'Percuma dengan bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'komuniti_4_1_2_option_3',
              'label' => 'Percuma dengan bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'komuniti_4_1_2_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
            4 => 
            array (
              'code' => 'komuniti_4_1_2_option_5',
              'label' => 'Berbayar - Tiada',
              'score' => 0.0,
            ),
            5 => 
            array (
              'code' => 'komuniti_4_1_2_option_6',
              'label' => 'Berbayar - Berbayar dengan bukti - Google Drive',
              'score' => 1.0,
            ),
            6 => 
            array (
              'code' => 'komuniti_4_1_2_option_7',
              'label' => 'Berbayar - Berbayar dengan bukti - Link Website',
              'score' => 2.0,
            ),
            7 => 
            array (
              'code' => 'komuniti_4_1_2_option_8',
              'label' => 'Berbayar - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'komuniti_4_2_1' => 
        array (
          'code' => '4.2.1',
          'question' => 'Senaraikan program dan projek yang dianjurkan di universiti terbuka kepada masyarakat yang melibatkan staf dan pelajar. Cth:  bantuan kewangan/pemindahan ilmu/syarahan umum/pendidikan bersama masyarakat
i. Ad-Hoc
ii. Berdasarkan program',
          'max' => 8.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'komuniti_4_2_1_option_1',
              'label' => 'Ad Hoc - Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'komuniti_4_2_1_option_2',
              'label' => 'Ad Hoc dengan bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'komuniti_4_2_1_option_3',
              'label' => 'Ad Hoc dengan bukti - Link Website',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'komuniti_4_2_1_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
            4 => 
            array (
              'code' => 'komuniti_4_2_1_option_5',
              'label' => 'Berbayar - Tiada',
              'score' => 0.0,
            ),
            5 => 
            array (
              'code' => 'komuniti_4_2_1_option_6',
              'label' => 'Berbayar - Berbayar dengan bukti - Google Drive',
              'score' => 1.0,
            ),
            6 => 
            array (
              'code' => 'komuniti_4_2_1_option_7',
              'label' => 'Berbayar - Berbayar dengan bukti - Link Website',
              'score' => 3.0,
            ),
            7 => 
            array (
              'code' => 'komuniti_4_2_1_option_8',
              'label' => 'Berbayar - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'komuniti_4_2_2' => 
        array (
          'code' => '4.2.2',
          'question' => 'Apakah inisiatif fakulti untuk menyokong pelajar atau staf dalam pembangunan profesional melalui program pembelajaran berterusan?
Contoh : Laporan kursus pembangunan profesional / Pensijilan',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'komuniti_4_2_2_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'komuniti_4_2_2_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'komuniti_4_2_2_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'komuniti_4_2_2_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'komuniti_4_2_3' => 
        array (
          'code' => '4.2.3',
          'question' => 'Adakah fakulti menjalankan program pembelajaran dalam talian atau hibrid untuk memudahkan staf dan pelajar belajar secara fleksibel?

Contoh Data platform e-pembelajaran yang digunakan/Statik Bilangan Kursus atau modul dalam talian',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'komuniti_4_2_3_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'komuniti_4_2_3_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'komuniti_4_2_3_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'komuniti_4_2_3_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'komuniti_4_3_1' => 
        array (
          'code' => '4.3.1',
          'question' => 'Adakah fakulti menggunakan pendekatan pintar (smart systems) untuk memantau penggunaan tenaga atau sumber lain?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'komuniti_4_3_1_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'komuniti_4_3_1_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'komuniti_4_3_1_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'komuniti_4_3_1_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'komuniti_4_3_2' => 
        array (
          'code' => '4.3.2',
          'question' => 'Adakah fakulti mempunyai program atau inisiatif yang mendidik pelajar dan staf mengenai penggunaan air dan tenaga secara mampan?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'komuniti_4_3_2_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'komuniti_4_3_2_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'komuniti_4_3_2_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'komuniti_4_3_2_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'komuniti_4_3_3' => 
        array (
          'code' => '4.3.3',
          'question' => 'Apakah langkah-langkah yang diambil oleh fakulti untuk meningkatkan kesedaran mengenai penggunaan air dan tenaga yang cekap dalam kalangan pelajar dan staf?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'komuniti_4_3_3_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'komuniti_4_3_3_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'komuniti_4_3_3_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'komuniti_4_3_3_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'komuniti_4_4_1' => 
        array (
          'code' => '4.4.1',
          'question' => 'Apakah inisiatif yang dilakukan oleh fakulti untuk melibatkan pelajar dan staf dalam pemuliharaan alam sekitar, seperti penanaman pokok, pembersihan alam sekitar atau projek pengurusan sisa?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'komuniti_4_4_1_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'komuniti_4_4_1_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'komuniti_4_4_1_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'komuniti_4_4_1_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'komuniti_4_4_2' => 
        array (
          'code' => '4.4.2',
          'question' => 'Adakah PTJ bekerjasama dengan masyarakat setempat melalui usaha mengekalkan ekosistem tanah (biodiversiti)',
          'max' => 2.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'komuniti_4_4_2_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'komuniti_4_4_2_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'komuniti_4_4_2_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
          ),
        ),
      ),
      'marking_code_map' => 
      array (
        '4.1.1' => 
        array (
          'code' => '4.1.1',
          'question' => 'Senaraikan  program dan projek dengan komuniti setempat (termasuk program sukarelawan pelajar) untuk menambah baik atau menggalakkan kesihatan & kesejahteraan kebersihan, pemakanan, perancangan keluarga, sukan, senaman, dan topik berkaitan kesihatan dan kesejahteraan lain
i. Percuma
ii. Berbayar',
          'max' => 6.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'komuniti_4_1_1_option_1',
              'label' => 'Percuma - Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'komuniti_4_1_1_option_2',
              'label' => 'Percuma dengan bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'komuniti_4_1_1_option_3',
              'label' => 'Percuma dengan bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'komuniti_4_1_1_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
            4 => 
            array (
              'code' => 'komuniti_4_1_1_option_5',
              'label' => 'Berbayar - Tiada',
              'score' => 0.0,
            ),
            5 => 
            array (
              'code' => 'komuniti_4_1_1_option_6',
              'label' => 'Berbayar - Berbayar dengan bukti - Google Drive',
              'score' => 1.0,
            ),
            6 => 
            array (
              'code' => 'komuniti_4_1_1_option_7',
              'label' => 'Berbayar - Berbayar dengan bukti - Link Website',
              'score' => 2.0,
            ),
            7 => 
            array (
              'code' => 'komuniti_4_1_1_option_8',
              'label' => 'Berbayar - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '4.1.2' => 
        array (
          'code' => '4.1.2',
          'question' => 'Senaraikan bentuk latihan atau pendidikan yang diberikan kepada masyarakat untuk meningkatkan pengetahuan mereka tentang cara menjaga kesihatan dan mencegah penyakit?',
          'max' => 6.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'komuniti_4_1_2_option_1',
              'label' => 'Percuma - Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'komuniti_4_1_2_option_2',
              'label' => 'Percuma dengan bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'komuniti_4_1_2_option_3',
              'label' => 'Percuma dengan bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'komuniti_4_1_2_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
            4 => 
            array (
              'code' => 'komuniti_4_1_2_option_5',
              'label' => 'Berbayar - Tiada',
              'score' => 0.0,
            ),
            5 => 
            array (
              'code' => 'komuniti_4_1_2_option_6',
              'label' => 'Berbayar - Berbayar dengan bukti - Google Drive',
              'score' => 1.0,
            ),
            6 => 
            array (
              'code' => 'komuniti_4_1_2_option_7',
              'label' => 'Berbayar - Berbayar dengan bukti - Link Website',
              'score' => 2.0,
            ),
            7 => 
            array (
              'code' => 'komuniti_4_1_2_option_8',
              'label' => 'Berbayar - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '4.2.1' => 
        array (
          'code' => '4.2.1',
          'question' => 'Senaraikan program dan projek yang dianjurkan di universiti terbuka kepada masyarakat yang melibatkan staf dan pelajar. Cth:  bantuan kewangan/pemindahan ilmu/syarahan umum/pendidikan bersama masyarakat
i. Ad-Hoc
ii. Berdasarkan program',
          'max' => 8.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'komuniti_4_2_1_option_1',
              'label' => 'Ad Hoc - Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'komuniti_4_2_1_option_2',
              'label' => 'Ad Hoc dengan bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'komuniti_4_2_1_option_3',
              'label' => 'Ad Hoc dengan bukti - Link Website',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'komuniti_4_2_1_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
            4 => 
            array (
              'code' => 'komuniti_4_2_1_option_5',
              'label' => 'Berbayar - Tiada',
              'score' => 0.0,
            ),
            5 => 
            array (
              'code' => 'komuniti_4_2_1_option_6',
              'label' => 'Berbayar - Berbayar dengan bukti - Google Drive',
              'score' => 1.0,
            ),
            6 => 
            array (
              'code' => 'komuniti_4_2_1_option_7',
              'label' => 'Berbayar - Berbayar dengan bukti - Link Website',
              'score' => 3.0,
            ),
            7 => 
            array (
              'code' => 'komuniti_4_2_1_option_8',
              'label' => 'Berbayar - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '4.2.2' => 
        array (
          'code' => '4.2.2',
          'question' => 'Apakah inisiatif fakulti untuk menyokong pelajar atau staf dalam pembangunan profesional melalui program pembelajaran berterusan?
Contoh : Laporan kursus pembangunan profesional / Pensijilan',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'komuniti_4_2_2_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'komuniti_4_2_2_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'komuniti_4_2_2_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'komuniti_4_2_2_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '4.2.3' => 
        array (
          'code' => '4.2.3',
          'question' => 'Adakah fakulti menjalankan program pembelajaran dalam talian atau hibrid untuk memudahkan staf dan pelajar belajar secara fleksibel?

Contoh Data platform e-pembelajaran yang digunakan/Statik Bilangan Kursus atau modul dalam talian',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'komuniti_4_2_3_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'komuniti_4_2_3_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'komuniti_4_2_3_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'komuniti_4_2_3_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '4.3.1' => 
        array (
          'code' => '4.3.1',
          'question' => 'Adakah fakulti menggunakan pendekatan pintar (smart systems) untuk memantau penggunaan tenaga atau sumber lain?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'komuniti_4_3_1_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'komuniti_4_3_1_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'komuniti_4_3_1_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'komuniti_4_3_1_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '4.3.2' => 
        array (
          'code' => '4.3.2',
          'question' => 'Adakah fakulti mempunyai program atau inisiatif yang mendidik pelajar dan staf mengenai penggunaan air dan tenaga secara mampan?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'komuniti_4_3_2_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'komuniti_4_3_2_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'komuniti_4_3_2_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'komuniti_4_3_2_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '4.3.3' => 
        array (
          'code' => '4.3.3',
          'question' => 'Apakah langkah-langkah yang diambil oleh fakulti untuk meningkatkan kesedaran mengenai penggunaan air dan tenaga yang cekap dalam kalangan pelajar dan staf?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'komuniti_4_3_3_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'komuniti_4_3_3_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'komuniti_4_3_3_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'komuniti_4_3_3_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '4.4.1' => 
        array (
          'code' => '4.4.1',
          'question' => 'Apakah inisiatif yang dilakukan oleh fakulti untuk melibatkan pelajar dan staf dalam pemuliharaan alam sekitar, seperti penanaman pokok, pembersihan alam sekitar atau projek pengurusan sisa?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'komuniti_4_4_1_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'komuniti_4_4_1_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'komuniti_4_4_1_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'komuniti_4_4_1_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '4.4.2' => 
        array (
          'code' => '4.4.2',
          'question' => 'Adakah PTJ bekerjasama dengan masyarakat setempat melalui usaha mengekalkan ekosistem tanah (biodiversiti)',
          'max' => 2.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'komuniti_4_4_2_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'komuniti_4_4_2_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'komuniti_4_4_2_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
          ),
        ),
      ),
      'max' => 40.0,
    ),
    'alam-sekitar' => 
    array (
      'order' => 5,
      'label' => 'BAHAGIAN 5: ELEMEN ALAM SEKITAR',
      'subsections' => 
      array (
        '5.1 Infrastruktur' => 
        array (
        ),
        '5.1.1 Ekosistem (SDG15)' => 
        array (
          '5.1.1.1' => 
          array (
            'code' => '5.1.1.1',
            'question' => 'Fakulti menyediakan akses kepada kawasan lapang dan ruang hijau',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_1_1_1_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_1_1_1_option_2',
                'label' => 'Ya & Bukti - Google Drive',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_1_1_1_option_3',
                'label' => 'Ya & Bukti - Link Website',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'alam_5_1_1_1_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '5.1.1.2' => 
          array (
            'code' => '5.1.1.2',
            'question' => 'Fakulti menawarkan program pendidikan mengenai ekosistem (melibatkan flora dan fauna) kepada pelajar, komuniti tempatan atau kebangsaan',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_1_1_2_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_1_1_2_option_2',
                'label' => 'Ya & Bukti - Google Drive',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_1_1_2_option_3',
                'label' => 'Ya & Bukti - Link Website',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'alam_5_1_1_2_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '5.1.1.3' => 
          array (
            'code' => '5.1.1.3',
            'question' => 'Fakulti menjalankan program bersama komuniti, agensi atau industri berkaitan penggunaan dan pengurusan tanah yang mampan samada untuk pertanian, pelancongan atau konservasi.',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_1_1_3_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_1_1_3_option_2',
                'label' => 'Ya & Bukti - Google Drive',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_1_1_3_option_3',
                'label' => 'Ya & Bukti - Link Website',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'alam_5_1_1_3_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
        ),
        '5.1.2 Budaya dan Warisan Seni/Sejarah (SDG 11)' => 
        array (
          '5.1.2.1' => 
          array (
            'code' => '5.1.2.1',
            'question' => 'Fakulti melaksanakan projek dan/atau program pemindahan ilmu untuk merekod dan/atau memelihara warisan budaya tidak ketara seperti cerita rakyat, tradisi, bahasa, dan pengetahuan tempatan.',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_1_2_1_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_1_2_1_option_2',
                'label' => 'Ya & Bukti - Google Drive',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_1_2_1_option_3',
                'label' => 'Ya & Bukti - Link Website',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'alam_5_1_2_1_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '5.1.2.2' => 
          array (
            'code' => '5.1.2.2',
            'question' => 'Fakulti menyediakan akses awam kepada bangunan, monumen, ruang pameran/galeri, warisan budaya, karya seni atau artifak yang mempunyai kepentingan kepada sejarah, budaya atau teknologi.',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_1_2_2_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_1_2_2_option_2',
                'label' => 'Ya & Bukti - Google Drive',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_1_2_2_option_3',
                'label' => 'Ya & Bukti - Link Website',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'alam_5_1_2_2_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '5.1.2.3' => 
          array (
            'code' => '5.1.2.3',
            'question' => 'Fakulti menganjurkan program yang mengangkat seni tempatan termasuk persembahan kebudayaan, teater, orkestra, seni muzik, dan sebagainya',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_1_2_3_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_1_2_3_option_2',
                'label' => 'Ya & Bukti - Google Drive',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_1_2_3_option_3',
                'label' => 'Ya & Bukti - Link Website',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'alam_5_1_2_3_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '5.1.2.4' => 
          array (
            'code' => '5.1.2.4',
            'question' => 'Menyediakan akses awam ke bangunan dan/atau monumen atau landskap warisan semula jadi yang mempunyai kepentingan budaya
i. Percuma
ii. Berbayar',
            'max' => 8.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_1_2_4_option_1',
                'label' => 'Percuma - Tiada',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_1_2_4_option_2',
                'label' => 'Percuma dengan bukti - Google Drive',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_1_2_4_option_3',
                'label' => 'Percuma dengan bukti - Link Website',
                'score' => 3.0,
              ),
              3 => 
              array (
                'code' => 'alam_5_1_2_4_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
              4 => 
              array (
                'code' => 'alam_5_1_2_4_option_5',
                'label' => 'Berbayar - Tiada',
                'score' => 0.0,
              ),
              5 => 
              array (
                'code' => 'alam_5_1_2_4_option_6',
                'label' => 'Berbayar - Berbayar dengan bukti - Google Drive',
                'score' => 1.0,
              ),
              6 => 
              array (
                'code' => 'alam_5_1_2_4_option_7',
                'label' => 'Berbayar - Berbayar dengan bukti - Link Website',
                'score' => 3.0,
              ),
              7 => 
              array (
                'code' => 'alam_5_1_2_4_option_8',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
        ),
        '5.2 Pengurusan Tenaga' => 
        array (
          '5.2.1' => 
          array (
            'code' => '5.2.1',
            'question' => 'Fakulti mempunyai rancangan untuk menaik taraf bangunan sedia ada kepada kecekapan tenaga yang lebih tinggi?',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_2_1_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_2_1_option_2',
                'label' => 'Dalam Perancangan',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_2_1_option_3',
                'label' => 'Ada & Bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'alam_5_2_1_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '5.2.2' => 
          array (
            'code' => '5.2.2',
            'question' => 'Fakulti mempunyai rancangan kecekapan tenaga untuk mengurangkan keseluruhan penggunaan tenaga',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_2_2_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_2_2_option_2',
                'label' => 'Dalam Perancangan',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_2_2_option_3',
                'label' => 'Ada & Bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'alam_5_2_2_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '5.2.3' => 
          array (
            'code' => '5.2.3',
            'question' => 'Kemukakan bukti bergambar bangunan di fakulti yang mempunyai ciri-ciri bangunan dan/atau peralatan/kemudahan pintar (Cth: pintu automatik, sensor, CCTV dll)',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_2_3_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_2_3_option_2',
                'label' => 'Dalam Perancangan',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_2_3_option_3',
                'label' => 'Ada & Bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'alam_5_2_3_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '5.2.4(a)' => 
          array (
            'code' => '5.2.4(a)',
            'question' => 'Adakah PTJ anda mempunyai sistem tenaga boleh diperbaharui yang digunakan? (Cth: solar, biodiesel dll)',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_2_4_a_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_2_4_a_option_2',
                'label' => 'Ya & Bukti',
                'score' => 2.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_2_4_a_option_3',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '5.2.4(b)' => 
          array (
            'code' => '5.2.4(b)',
            'question' => 'Jika ada, berapakah jumlah  penghasilan tenaga boleh diperbaharui di PTJ (Watt)?',
            'max' => 2.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_2_4_b_option_1',
                'label' => 'Tiada Jawapan',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_2_4_b_option_2',
                'label' => 'Ada Jawapan',
                'score' => 2.0,
              ),
            ),
          ),
          '5.2.5' => 
          array (
            'code' => '5.2.5',
            'question' => 'Berapakah penggunaan tenaga elektrik bagi tempoh tiga tahun terakhir? (kWh)',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_2_5_option_1',
                'label' => '2021
(kWh) - Tiada Jawapan',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_2_5_option_2',
                'label' => 'Ada Jawapan',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_2_5_option_3',
                'label' => '2022
(kWh) - Tiada Jawapan',
                'score' => 0.0,
              ),
              3 => 
              array (
                'code' => 'alam_5_2_5_option_4',
                'label' => '2022
(kWh) - Ada Jawapan',
                'score' => 1.0,
              ),
              4 => 
              array (
                'code' => 'alam_5_2_5_option_5',
                'label' => '2023
(kWh) - Tiada Jawapan',
                'score' => 0.0,
              ),
              5 => 
              array (
                'code' => 'alam_5_2_5_option_6',
                'label' => '2023
(kWh) - Ada Jawapan',
                'score' => 1.0,
              ),
            ),
          ),
          '5.2.6' => 
          array (
            'code' => '5.2.6',
            'question' => 'Berapakah penjimatan elektrik di PTJ dalam setahun (kWh) berbanding tahun sebelumnya?',
            'max' => 2.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_2_6_option_1',
                'label' => 'Tiada Penjimatan',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_2_6_option_2',
                'label' => 'Ada Penjimatan',
                'score' => 2.0,
              ),
            ),
          ),
          '5.2.7' => 
          array (
            'code' => '5.2.7',
            'question' => 'Senaraikan inisiatif/program ke arah penjimatan tenaga di fakulti (Cth: audit, webinar, kempen kecekapan tenaga)',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_2_7_option_1',
                'label' => 'Tiada',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_2_7_option_2',
                'label' => 'Ada senarai tetapi tiada bukti',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_2_7_option_3',
                'label' => 'Ada senarai & bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'alam_5_2_7_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '5.2.8' => 
          array (
            'code' => '5.2.8',
            'question' => 'Fakulti menjalankan semakan tenaga untuk mengenal pasti kawasan/bangunan/ruang yang mempunyai pembaziran tenaga tertinggi.',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_2_8_option_1',
                'label' => 'Tiada',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_2_8_option_2',
                'label' => 'Ada senarai tetapi tiada bukti',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_2_8_option_3',
                'label' => 'Ada senarai & bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'alam_5_2_8_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '5.2.9' => 
          array (
            'code' => '5.2.9',
            'question' => 'Fakulti mempunyai inisiatif untuk pengurusan karbon dan pengurangan pelepasan karbon dioksida (Cth: menetapkan suhu penghawa dingin)',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_2_9_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_2_9_option_2',
                'label' => 'Ya',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_2_9_option_3',
                'label' => 'Ya & Bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'alam_5_2_9_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '5.2.10' => 
          array (
            'code' => '5.2.10',
            'question' => 'Fakulti menyediakan program/penganjuran bersama untuk komuniti setempat mempelajari kepentingan kecekapan tenaga dan tenaga bersih.',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_2_10_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_2_10_option_2',
                'label' => 'Ya',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_2_10_option_3',
                'label' => 'Ya & Bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'alam_5_2_10_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
        ),
        '5.3 Pengurusan Sisa (SDG12)' => 
        array (
          '5.3.1' => 
          array (
            'code' => '5.3.1',
            'question' => 'Adakah fakulti menjalankan program/aktiviti berkaitan sisa di fakult bagi tahun semasa? 
i. Organik
ii. e-waste (cth : elektronik/ peralatan elektrik pejabat/ mentol lampu/bateri/telefon bimbit)
iii. tekstil
ii. sisa terjadual (cth : kimia, ubatan, lab waste dll)
v. kertas
vi. plastik
(Cth: Gambar Program/Aktivti berkaitan)',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_3_1_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_3_1_option_2',
                'label' => 'Ya & Bukti - Google Drive',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_3_1_option_3',
                'label' => 'Ya & Bukti - Link Website',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'alam_5_3_1_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '5.3.2' => 
          array (
            'code' => '5.3.2',
            'question' => 'Adakah sisa yang dikumpulkan dikitar semula di fakulti? (oleh fakulti secara kolaborasi)',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_3_2_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_3_2_option_2',
                'label' => 'Ya',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_3_2_option_3',
                'label' => 'Ya & Bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'alam_5_3_2_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '5.3.3' => 
          array (
            'code' => '5.3.3',
            'question' => 'Fakulti mempunyai dasar, proses, atau amalan berkaitan pelupusan sisa, termasuk bahan berbahaya?',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_3_3_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_3_3_option_2',
                'label' => 'Ya & Bukti',
                'score' => 2.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_3_3_option_3',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '5.3.4' => 
          array (
            'code' => '5.3.4',
            'question' => 'Fakulti mempunyai dasar/proses/ inisiatif untuk mengurangkan sisa plastik di seluruh kawasan bangunan.',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_3_4_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_3_4_option_2',
                'label' => 'Ya & Bukti',
                'score' => 2.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_3_4_option_3',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '5.3.5' => 
          array (
            'code' => '5.3.5',
            'question' => 'Fakulti menerapkan amalan pengasingan sisa di kalangan pelajar dan staf (Cth: pengasingan sisa makanan dan sisa pepejal)',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_3_5_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_3_5_option_2',
                'label' => 'Ya & Bukti',
                'score' => 2.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_3_5_option_3',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
        ),
        '5.4 Pengurusan Air (SDG6)' => 
        array (
          '5.4.1' => 
          array (
            'code' => '5.4.1',
            'question' => 'Fakulti mengaplikasikan piawaian bangunan untuk meminimumkan penggunaan air (piawaian yang relevan perlu dinyatakan).',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_4_1_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_4_1_option_2',
                'label' => 'Ya & Bukti - Google Drive',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_4_1_option_3',
                'label' => 'Ya & Bukti - Link Website',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'alam_5_4_1_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '5.4.2' => 
          array (
            'code' => '5.4.2',
            'question' => 'Adakah PTJ anda mempunyai program penggunaan secara lestari melalui peralatan cekap air?',
            'max' => 4.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_4_2_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_4_2_option_2',
                'label' => 'Ya & Bukti - Google Drive',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_4_2_option_3',
                'label' => 'Ya & Bukti - Link Website',
                'score' => 3.0,
              ),
              3 => 
              array (
                'code' => 'alam_5_4_2_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '5.4.3' => 
          array (
            'code' => '5.4.3',
            'question' => 'Adakah fakulti mempunyai panduan pengurusan air lestari dan diletakkan di tempat yang mudah dilihat?',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_4_3_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_4_3_option_2',
                'label' => 'Ya & Bukti',
                'score' => 2.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_4_3_option_3',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
        ),
        '5.5 Pengangkutan (SDG 11)' => 
        array (
        ),
        '5.5.1 Pengurusan' => 
        array (
          '5.5.1.1' => 
          array (
            'code' => '5.5.1.1',
            'question' => 'Fakulti mengukur/menetapkan sasaran/ mempromosikan pengangkutan harian yang lebih lestari (berjalan kaki, berbasikal, atau pengangkutan tanpa motor lain, vanpool, carpool, bas ulang-alik atau pengangkutan awam, e-bike, skuter atau moped, atau kenderaan elektrik)',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_5_1_1_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_5_1_1_option_2',
                'label' => 'Ya & Bukti',
                'score' => 2.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_5_1_1_option_3',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '5.5.1.2' => 
          array (
            'code' => '5.5.1.2',
            'question' => 'Fakulti menyediakan kemudahan yang menyokong kepada penggunaan kenderaan mesra alam. (cth: kemudahan stesen pengecasan kenderaan elektrik)',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_5_1_2_option_1',
                'label' => 'Tiada',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_5_1_2_option_2',
                'label' => 'Disediakan Berbayar',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_5_1_2_option_3',
                'label' => 'Disediakan Percuma',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'alam_5_5_1_2_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '5.5.1.3' => 
          array (
            'code' => '5.5.1.3',
            'question' => 'Adakah di PTJ anda menggalakan berkongsi kereta dan menggunakan kenderaan mobiliti mikro (micromobility)?',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_5_1_3_option_1',
                'label' => 'Tiada',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_5_1_3_option_2',
                'label' => 'Ada Perancangan',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_5_1_3_option_3',
                'label' => 'Ada Perancangan & Pemantauan Bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'alam_5_5_1_3_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '5.5.1.4' => 
          array (
            'code' => '5.5.1.4',
            'question' => 'Fakulti menyediakan kemudahan tempat meletak basikal?',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_5_1_4_option_1',
                'label' => 'Tiada',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_5_1_4_option_2',
                'label' => 'Ada Perancangan',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_5_1_4_option_3',
                'label' => 'Ada & Pemantauan Bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'alam_5_5_1_4_option_4',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
        ),
        '5.5.2 Inisiatif Menggalakkan Pejalan Kaki' => 
        array (
          '5.5.2.1' => 
          array (
            'code' => '5.5.2.1',
            'question' => 'Fakulti mempunyai kemudahan pejalan kaki yang selamat dan selesa serta mempamerkan peta pandu arah yang tepat',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_5_2_1_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_5_2_1_option_2',
                'label' => 'Ya',
                'score' => 2.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_5_2_1_option_3',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '5.5.2.2' => 
          array (
            'code' => '5.5.2.2',
            'question' => 'Fakulti menyediakan susur pejalan kaki berbumbung yang selamat untuk semua kategori pengguna (universal design - rekabentuk sejagat)',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'alam_5_5_2_2_option_1',
                'label' => 'Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'alam_5_5_2_2_option_2',
                'label' => 'Ya & Bukti',
                'score' => 2.0,
              ),
              2 => 
              array (
                'code' => 'alam_5_5_2_2_option_3',
                'label' => 'Penerangan',
                'score' => 1.0,
              ),
              3 => 
              array (
                'code' => 'alam_5_5_2_2_option_4',
                'label' => 'Penerangan - JUMLAH MARKAH',
                'score' => 0.0,
              ),
            ),
          ),
        ),
      ),
      'indicators' => 
      array (
        'alam_5_1_1_1' => 
        array (
          'code' => '5.1.1.1',
          'question' => 'Fakulti menyediakan akses kepada kawasan lapang dan ruang hijau',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_1_1_1_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_1_1_1_option_2',
              'label' => 'Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_1_1_1_option_3',
              'label' => 'Ya & Bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_1_1_1_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_1_1_2' => 
        array (
          'code' => '5.1.1.2',
          'question' => 'Fakulti menawarkan program pendidikan mengenai ekosistem (melibatkan flora dan fauna) kepada pelajar, komuniti tempatan atau kebangsaan',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_1_1_2_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_1_1_2_option_2',
              'label' => 'Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_1_1_2_option_3',
              'label' => 'Ya & Bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_1_1_2_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_1_1_3' => 
        array (
          'code' => '5.1.1.3',
          'question' => 'Fakulti menjalankan program bersama komuniti, agensi atau industri berkaitan penggunaan dan pengurusan tanah yang mampan samada untuk pertanian, pelancongan atau konservasi.',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_1_1_3_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_1_1_3_option_2',
              'label' => 'Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_1_1_3_option_3',
              'label' => 'Ya & Bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_1_1_3_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_1_2_1' => 
        array (
          'code' => '5.1.2.1',
          'question' => 'Fakulti melaksanakan projek dan/atau program pemindahan ilmu untuk merekod dan/atau memelihara warisan budaya tidak ketara seperti cerita rakyat, tradisi, bahasa, dan pengetahuan tempatan.',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_1_2_1_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_1_2_1_option_2',
              'label' => 'Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_1_2_1_option_3',
              'label' => 'Ya & Bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_1_2_1_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_1_2_2' => 
        array (
          'code' => '5.1.2.2',
          'question' => 'Fakulti menyediakan akses awam kepada bangunan, monumen, ruang pameran/galeri, warisan budaya, karya seni atau artifak yang mempunyai kepentingan kepada sejarah, budaya atau teknologi.',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_1_2_2_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_1_2_2_option_2',
              'label' => 'Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_1_2_2_option_3',
              'label' => 'Ya & Bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_1_2_2_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_1_2_3' => 
        array (
          'code' => '5.1.2.3',
          'question' => 'Fakulti menganjurkan program yang mengangkat seni tempatan termasuk persembahan kebudayaan, teater, orkestra, seni muzik, dan sebagainya',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_1_2_3_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_1_2_3_option_2',
              'label' => 'Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_1_2_3_option_3',
              'label' => 'Ya & Bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_1_2_3_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_1_2_4' => 
        array (
          'code' => '5.1.2.4',
          'question' => 'Menyediakan akses awam ke bangunan dan/atau monumen atau landskap warisan semula jadi yang mempunyai kepentingan budaya
i. Percuma
ii. Berbayar',
          'max' => 8.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_1_2_4_option_1',
              'label' => 'Percuma - Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_1_2_4_option_2',
              'label' => 'Percuma dengan bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_1_2_4_option_3',
              'label' => 'Percuma dengan bukti - Link Website',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_1_2_4_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
            4 => 
            array (
              'code' => 'alam_5_1_2_4_option_5',
              'label' => 'Berbayar - Tiada',
              'score' => 0.0,
            ),
            5 => 
            array (
              'code' => 'alam_5_1_2_4_option_6',
              'label' => 'Berbayar - Berbayar dengan bukti - Google Drive',
              'score' => 1.0,
            ),
            6 => 
            array (
              'code' => 'alam_5_1_2_4_option_7',
              'label' => 'Berbayar - Berbayar dengan bukti - Link Website',
              'score' => 3.0,
            ),
            7 => 
            array (
              'code' => 'alam_5_1_2_4_option_8',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_2_1' => 
        array (
          'code' => '5.2.1',
          'question' => 'Fakulti mempunyai rancangan untuk menaik taraf bangunan sedia ada kepada kecekapan tenaga yang lebih tinggi?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_2_1_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_2_1_option_2',
              'label' => 'Dalam Perancangan',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_2_1_option_3',
              'label' => 'Ada & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_2_1_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_2_2' => 
        array (
          'code' => '5.2.2',
          'question' => 'Fakulti mempunyai rancangan kecekapan tenaga untuk mengurangkan keseluruhan penggunaan tenaga',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_2_2_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_2_2_option_2',
              'label' => 'Dalam Perancangan',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_2_2_option_3',
              'label' => 'Ada & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_2_2_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_2_3' => 
        array (
          'code' => '5.2.3',
          'question' => 'Kemukakan bukti bergambar bangunan di fakulti yang mempunyai ciri-ciri bangunan dan/atau peralatan/kemudahan pintar (Cth: pintu automatik, sensor, CCTV dll)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_2_3_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_2_3_option_2',
              'label' => 'Dalam Perancangan',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_2_3_option_3',
              'label' => 'Ada & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_2_3_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_2_4_a' => 
        array (
          'code' => '5.2.4(a)',
          'question' => 'Adakah PTJ anda mempunyai sistem tenaga boleh diperbaharui yang digunakan? (Cth: solar, biodiesel dll)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_2_4_a_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_2_4_a_option_2',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_2_4_a_option_3',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_2_4_b' => 
        array (
          'code' => '5.2.4(b)',
          'question' => 'Jika ada, berapakah jumlah  penghasilan tenaga boleh diperbaharui di PTJ (Watt)?',
          'max' => 2.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_2_4_b_option_1',
              'label' => 'Tiada Jawapan',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_2_4_b_option_2',
              'label' => 'Ada Jawapan',
              'score' => 2.0,
            ),
          ),
        ),
        'alam_5_2_5' => 
        array (
          'code' => '5.2.5',
          'question' => 'Berapakah penggunaan tenaga elektrik bagi tempoh tiga tahun terakhir? (kWh)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_2_5_option_1',
              'label' => '2021
(kWh) - Tiada Jawapan',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_2_5_option_2',
              'label' => 'Ada Jawapan',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_2_5_option_3',
              'label' => '2022
(kWh) - Tiada Jawapan',
              'score' => 0.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_2_5_option_4',
              'label' => '2022
(kWh) - Ada Jawapan',
              'score' => 1.0,
            ),
            4 => 
            array (
              'code' => 'alam_5_2_5_option_5',
              'label' => '2023
(kWh) - Tiada Jawapan',
              'score' => 0.0,
            ),
            5 => 
            array (
              'code' => 'alam_5_2_5_option_6',
              'label' => '2023
(kWh) - Ada Jawapan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_2_6' => 
        array (
          'code' => '5.2.6',
          'question' => 'Berapakah penjimatan elektrik di PTJ dalam setahun (kWh) berbanding tahun sebelumnya?',
          'max' => 2.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_2_6_option_1',
              'label' => 'Tiada Penjimatan',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_2_6_option_2',
              'label' => 'Ada Penjimatan',
              'score' => 2.0,
            ),
          ),
        ),
        'alam_5_2_7' => 
        array (
          'code' => '5.2.7',
          'question' => 'Senaraikan inisiatif/program ke arah penjimatan tenaga di fakulti (Cth: audit, webinar, kempen kecekapan tenaga)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_2_7_option_1',
              'label' => 'Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_2_7_option_2',
              'label' => 'Ada senarai tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_2_7_option_3',
              'label' => 'Ada senarai & bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_2_7_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_2_8' => 
        array (
          'code' => '5.2.8',
          'question' => 'Fakulti menjalankan semakan tenaga untuk mengenal pasti kawasan/bangunan/ruang yang mempunyai pembaziran tenaga tertinggi.',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_2_8_option_1',
              'label' => 'Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_2_8_option_2',
              'label' => 'Ada senarai tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_2_8_option_3',
              'label' => 'Ada senarai & bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_2_8_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_2_9' => 
        array (
          'code' => '5.2.9',
          'question' => 'Fakulti mempunyai inisiatif untuk pengurusan karbon dan pengurangan pelepasan karbon dioksida (Cth: menetapkan suhu penghawa dingin)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_2_9_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_2_9_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_2_9_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_2_9_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_2_10' => 
        array (
          'code' => '5.2.10',
          'question' => 'Fakulti menyediakan program/penganjuran bersama untuk komuniti setempat mempelajari kepentingan kecekapan tenaga dan tenaga bersih.',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_2_10_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_2_10_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_2_10_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_2_10_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_3_1' => 
        array (
          'code' => '5.3.1',
          'question' => 'Adakah fakulti menjalankan program/aktiviti berkaitan sisa di fakult bagi tahun semasa? 
i. Organik
ii. e-waste (cth : elektronik/ peralatan elektrik pejabat/ mentol lampu/bateri/telefon bimbit)
iii. tekstil
ii. sisa terjadual (cth : kimia, ubatan, lab waste dll)
v. kertas
vi. plastik
(Cth: Gambar Program/Aktivti berkaitan)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_3_1_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_3_1_option_2',
              'label' => 'Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_3_1_option_3',
              'label' => 'Ya & Bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_3_1_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_3_2' => 
        array (
          'code' => '5.3.2',
          'question' => 'Adakah sisa yang dikumpulkan dikitar semula di fakulti? (oleh fakulti secara kolaborasi)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_3_2_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_3_2_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_3_2_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_3_2_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_3_3' => 
        array (
          'code' => '5.3.3',
          'question' => 'Fakulti mempunyai dasar, proses, atau amalan berkaitan pelupusan sisa, termasuk bahan berbahaya?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_3_3_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_3_3_option_2',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_3_3_option_3',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_3_4' => 
        array (
          'code' => '5.3.4',
          'question' => 'Fakulti mempunyai dasar/proses/ inisiatif untuk mengurangkan sisa plastik di seluruh kawasan bangunan.',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_3_4_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_3_4_option_2',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_3_4_option_3',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_3_5' => 
        array (
          'code' => '5.3.5',
          'question' => 'Fakulti menerapkan amalan pengasingan sisa di kalangan pelajar dan staf (Cth: pengasingan sisa makanan dan sisa pepejal)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_3_5_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_3_5_option_2',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_3_5_option_3',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_4_1' => 
        array (
          'code' => '5.4.1',
          'question' => 'Fakulti mengaplikasikan piawaian bangunan untuk meminimumkan penggunaan air (piawaian yang relevan perlu dinyatakan).',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_4_1_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_4_1_option_2',
              'label' => 'Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_4_1_option_3',
              'label' => 'Ya & Bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_4_1_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_4_2' => 
        array (
          'code' => '5.4.2',
          'question' => 'Adakah PTJ anda mempunyai program penggunaan secara lestari melalui peralatan cekap air?',
          'max' => 4.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_4_2_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_4_2_option_2',
              'label' => 'Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_4_2_option_3',
              'label' => 'Ya & Bukti - Link Website',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_4_2_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_4_3' => 
        array (
          'code' => '5.4.3',
          'question' => 'Adakah fakulti mempunyai panduan pengurusan air lestari dan diletakkan di tempat yang mudah dilihat?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_4_3_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_4_3_option_2',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_4_3_option_3',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_5_1_1' => 
        array (
          'code' => '5.5.1.1',
          'question' => 'Fakulti mengukur/menetapkan sasaran/ mempromosikan pengangkutan harian yang lebih lestari (berjalan kaki, berbasikal, atau pengangkutan tanpa motor lain, vanpool, carpool, bas ulang-alik atau pengangkutan awam, e-bike, skuter atau moped, atau kenderaan elektrik)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_5_1_1_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_5_1_1_option_2',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_5_1_1_option_3',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_5_1_2' => 
        array (
          'code' => '5.5.1.2',
          'question' => 'Fakulti menyediakan kemudahan yang menyokong kepada penggunaan kenderaan mesra alam. (cth: kemudahan stesen pengecasan kenderaan elektrik)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_5_1_2_option_1',
              'label' => 'Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_5_1_2_option_2',
              'label' => 'Disediakan Berbayar',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_5_1_2_option_3',
              'label' => 'Disediakan Percuma',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_5_1_2_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_5_1_3' => 
        array (
          'code' => '5.5.1.3',
          'question' => 'Adakah di PTJ anda menggalakan berkongsi kereta dan menggunakan kenderaan mobiliti mikro (micromobility)?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_5_1_3_option_1',
              'label' => 'Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_5_1_3_option_2',
              'label' => 'Ada Perancangan',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_5_1_3_option_3',
              'label' => 'Ada Perancangan & Pemantauan Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_5_1_3_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_5_1_4' => 
        array (
          'code' => '5.5.1.4',
          'question' => 'Fakulti menyediakan kemudahan tempat meletak basikal?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_5_1_4_option_1',
              'label' => 'Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_5_1_4_option_2',
              'label' => 'Ada Perancangan',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_5_1_4_option_3',
              'label' => 'Ada & Pemantauan Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_5_1_4_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_5_2_1' => 
        array (
          'code' => '5.5.2.1',
          'question' => 'Fakulti mempunyai kemudahan pejalan kaki yang selamat dan selesa serta mempamerkan peta pandu arah yang tepat',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_5_2_1_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_5_2_1_option_2',
              'label' => 'Ya',
              'score' => 2.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_5_2_1_option_3',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'alam_5_5_2_2' => 
        array (
          'code' => '5.5.2.2',
          'question' => 'Fakulti menyediakan susur pejalan kaki berbumbung yang selamat untuk semua kategori pengguna (universal design - rekabentuk sejagat)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_5_2_2_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_5_2_2_option_2',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_5_2_2_option_3',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_5_2_2_option_4',
              'label' => 'Penerangan - JUMLAH MARKAH',
              'score' => 0.0,
            ),
          ),
        ),
      ),
      'marking_code_map' => 
      array (
        '5.1.1.1' => 
        array (
          'code' => '5.1.1.1',
          'question' => 'Fakulti menyediakan akses kepada kawasan lapang dan ruang hijau',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_1_1_1_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_1_1_1_option_2',
              'label' => 'Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_1_1_1_option_3',
              'label' => 'Ya & Bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_1_1_1_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.1.1.2' => 
        array (
          'code' => '5.1.1.2',
          'question' => 'Fakulti menawarkan program pendidikan mengenai ekosistem (melibatkan flora dan fauna) kepada pelajar, komuniti tempatan atau kebangsaan',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_1_1_2_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_1_1_2_option_2',
              'label' => 'Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_1_1_2_option_3',
              'label' => 'Ya & Bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_1_1_2_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.1.1.3' => 
        array (
          'code' => '5.1.1.3',
          'question' => 'Fakulti menjalankan program bersama komuniti, agensi atau industri berkaitan penggunaan dan pengurusan tanah yang mampan samada untuk pertanian, pelancongan atau konservasi.',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_1_1_3_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_1_1_3_option_2',
              'label' => 'Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_1_1_3_option_3',
              'label' => 'Ya & Bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_1_1_3_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.1.2.1' => 
        array (
          'code' => '5.1.2.1',
          'question' => 'Fakulti melaksanakan projek dan/atau program pemindahan ilmu untuk merekod dan/atau memelihara warisan budaya tidak ketara seperti cerita rakyat, tradisi, bahasa, dan pengetahuan tempatan.',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_1_2_1_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_1_2_1_option_2',
              'label' => 'Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_1_2_1_option_3',
              'label' => 'Ya & Bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_1_2_1_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.1.2.2' => 
        array (
          'code' => '5.1.2.2',
          'question' => 'Fakulti menyediakan akses awam kepada bangunan, monumen, ruang pameran/galeri, warisan budaya, karya seni atau artifak yang mempunyai kepentingan kepada sejarah, budaya atau teknologi.',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_1_2_2_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_1_2_2_option_2',
              'label' => 'Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_1_2_2_option_3',
              'label' => 'Ya & Bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_1_2_2_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.1.2.3' => 
        array (
          'code' => '5.1.2.3',
          'question' => 'Fakulti menganjurkan program yang mengangkat seni tempatan termasuk persembahan kebudayaan, teater, orkestra, seni muzik, dan sebagainya',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_1_2_3_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_1_2_3_option_2',
              'label' => 'Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_1_2_3_option_3',
              'label' => 'Ya & Bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_1_2_3_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.1.2.4' => 
        array (
          'code' => '5.1.2.4',
          'question' => 'Menyediakan akses awam ke bangunan dan/atau monumen atau landskap warisan semula jadi yang mempunyai kepentingan budaya
i. Percuma
ii. Berbayar',
          'max' => 8.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_1_2_4_option_1',
              'label' => 'Percuma - Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_1_2_4_option_2',
              'label' => 'Percuma dengan bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_1_2_4_option_3',
              'label' => 'Percuma dengan bukti - Link Website',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_1_2_4_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
            4 => 
            array (
              'code' => 'alam_5_1_2_4_option_5',
              'label' => 'Berbayar - Tiada',
              'score' => 0.0,
            ),
            5 => 
            array (
              'code' => 'alam_5_1_2_4_option_6',
              'label' => 'Berbayar - Berbayar dengan bukti - Google Drive',
              'score' => 1.0,
            ),
            6 => 
            array (
              'code' => 'alam_5_1_2_4_option_7',
              'label' => 'Berbayar - Berbayar dengan bukti - Link Website',
              'score' => 3.0,
            ),
            7 => 
            array (
              'code' => 'alam_5_1_2_4_option_8',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.2.1' => 
        array (
          'code' => '5.2.1',
          'question' => 'Fakulti mempunyai rancangan untuk menaik taraf bangunan sedia ada kepada kecekapan tenaga yang lebih tinggi?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_2_1_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_2_1_option_2',
              'label' => 'Dalam Perancangan',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_2_1_option_3',
              'label' => 'Ada & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_2_1_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.2.2' => 
        array (
          'code' => '5.2.2',
          'question' => 'Fakulti mempunyai rancangan kecekapan tenaga untuk mengurangkan keseluruhan penggunaan tenaga',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_2_2_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_2_2_option_2',
              'label' => 'Dalam Perancangan',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_2_2_option_3',
              'label' => 'Ada & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_2_2_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.2.3' => 
        array (
          'code' => '5.2.3',
          'question' => 'Kemukakan bukti bergambar bangunan di fakulti yang mempunyai ciri-ciri bangunan dan/atau peralatan/kemudahan pintar (Cth: pintu automatik, sensor, CCTV dll)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_2_3_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_2_3_option_2',
              'label' => 'Dalam Perancangan',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_2_3_option_3',
              'label' => 'Ada & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_2_3_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.2.4(a)' => 
        array (
          'code' => '5.2.4(a)',
          'question' => 'Adakah PTJ anda mempunyai sistem tenaga boleh diperbaharui yang digunakan? (Cth: solar, biodiesel dll)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_2_4_a_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_2_4_a_option_2',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_2_4_a_option_3',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.2.4(b)' => 
        array (
          'code' => '5.2.4(b)',
          'question' => 'Jika ada, berapakah jumlah  penghasilan tenaga boleh diperbaharui di PTJ (Watt)?',
          'max' => 2.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_2_4_b_option_1',
              'label' => 'Tiada Jawapan',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_2_4_b_option_2',
              'label' => 'Ada Jawapan',
              'score' => 2.0,
            ),
          ),
        ),
        '5.2.5' => 
        array (
          'code' => '5.2.5',
          'question' => 'Berapakah penggunaan tenaga elektrik bagi tempoh tiga tahun terakhir? (kWh)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_2_5_option_1',
              'label' => '2021
(kWh) - Tiada Jawapan',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_2_5_option_2',
              'label' => 'Ada Jawapan',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_2_5_option_3',
              'label' => '2022
(kWh) - Tiada Jawapan',
              'score' => 0.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_2_5_option_4',
              'label' => '2022
(kWh) - Ada Jawapan',
              'score' => 1.0,
            ),
            4 => 
            array (
              'code' => 'alam_5_2_5_option_5',
              'label' => '2023
(kWh) - Tiada Jawapan',
              'score' => 0.0,
            ),
            5 => 
            array (
              'code' => 'alam_5_2_5_option_6',
              'label' => '2023
(kWh) - Ada Jawapan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.2.6' => 
        array (
          'code' => '5.2.6',
          'question' => 'Berapakah penjimatan elektrik di PTJ dalam setahun (kWh) berbanding tahun sebelumnya?',
          'max' => 2.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_2_6_option_1',
              'label' => 'Tiada Penjimatan',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_2_6_option_2',
              'label' => 'Ada Penjimatan',
              'score' => 2.0,
            ),
          ),
        ),
        '5.2.7' => 
        array (
          'code' => '5.2.7',
          'question' => 'Senaraikan inisiatif/program ke arah penjimatan tenaga di fakulti (Cth: audit, webinar, kempen kecekapan tenaga)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_2_7_option_1',
              'label' => 'Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_2_7_option_2',
              'label' => 'Ada senarai tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_2_7_option_3',
              'label' => 'Ada senarai & bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_2_7_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.2.8' => 
        array (
          'code' => '5.2.8',
          'question' => 'Fakulti menjalankan semakan tenaga untuk mengenal pasti kawasan/bangunan/ruang yang mempunyai pembaziran tenaga tertinggi.',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_2_8_option_1',
              'label' => 'Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_2_8_option_2',
              'label' => 'Ada senarai tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_2_8_option_3',
              'label' => 'Ada senarai & bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_2_8_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.2.9' => 
        array (
          'code' => '5.2.9',
          'question' => 'Fakulti mempunyai inisiatif untuk pengurusan karbon dan pengurangan pelepasan karbon dioksida (Cth: menetapkan suhu penghawa dingin)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_2_9_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_2_9_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_2_9_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_2_9_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.2.10' => 
        array (
          'code' => '5.2.10',
          'question' => 'Fakulti menyediakan program/penganjuran bersama untuk komuniti setempat mempelajari kepentingan kecekapan tenaga dan tenaga bersih.',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_2_10_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_2_10_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_2_10_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_2_10_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.3.1' => 
        array (
          'code' => '5.3.1',
          'question' => 'Adakah fakulti menjalankan program/aktiviti berkaitan sisa di fakult bagi tahun semasa? 
i. Organik
ii. e-waste (cth : elektronik/ peralatan elektrik pejabat/ mentol lampu/bateri/telefon bimbit)
iii. tekstil
ii. sisa terjadual (cth : kimia, ubatan, lab waste dll)
v. kertas
vi. plastik
(Cth: Gambar Program/Aktivti berkaitan)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_3_1_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_3_1_option_2',
              'label' => 'Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_3_1_option_3',
              'label' => 'Ya & Bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_3_1_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.3.2' => 
        array (
          'code' => '5.3.2',
          'question' => 'Adakah sisa yang dikumpulkan dikitar semula di fakulti? (oleh fakulti secara kolaborasi)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_3_2_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_3_2_option_2',
              'label' => 'Ya',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_3_2_option_3',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_3_2_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.3.3' => 
        array (
          'code' => '5.3.3',
          'question' => 'Fakulti mempunyai dasar, proses, atau amalan berkaitan pelupusan sisa, termasuk bahan berbahaya?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_3_3_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_3_3_option_2',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_3_3_option_3',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.3.4' => 
        array (
          'code' => '5.3.4',
          'question' => 'Fakulti mempunyai dasar/proses/ inisiatif untuk mengurangkan sisa plastik di seluruh kawasan bangunan.',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_3_4_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_3_4_option_2',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_3_4_option_3',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.3.5' => 
        array (
          'code' => '5.3.5',
          'question' => 'Fakulti menerapkan amalan pengasingan sisa di kalangan pelajar dan staf (Cth: pengasingan sisa makanan dan sisa pepejal)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_3_5_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_3_5_option_2',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_3_5_option_3',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.4.1' => 
        array (
          'code' => '5.4.1',
          'question' => 'Fakulti mengaplikasikan piawaian bangunan untuk meminimumkan penggunaan air (piawaian yang relevan perlu dinyatakan).',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_4_1_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_4_1_option_2',
              'label' => 'Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_4_1_option_3',
              'label' => 'Ya & Bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_4_1_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.4.2' => 
        array (
          'code' => '5.4.2',
          'question' => 'Adakah PTJ anda mempunyai program penggunaan secara lestari melalui peralatan cekap air?',
          'max' => 4.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_4_2_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_4_2_option_2',
              'label' => 'Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_4_2_option_3',
              'label' => 'Ya & Bukti - Link Website',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_4_2_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.4.3' => 
        array (
          'code' => '5.4.3',
          'question' => 'Adakah fakulti mempunyai panduan pengurusan air lestari dan diletakkan di tempat yang mudah dilihat?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_4_3_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_4_3_option_2',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_4_3_option_3',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.5.1.1' => 
        array (
          'code' => '5.5.1.1',
          'question' => 'Fakulti mengukur/menetapkan sasaran/ mempromosikan pengangkutan harian yang lebih lestari (berjalan kaki, berbasikal, atau pengangkutan tanpa motor lain, vanpool, carpool, bas ulang-alik atau pengangkutan awam, e-bike, skuter atau moped, atau kenderaan elektrik)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_5_1_1_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_5_1_1_option_2',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_5_1_1_option_3',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.5.1.2' => 
        array (
          'code' => '5.5.1.2',
          'question' => 'Fakulti menyediakan kemudahan yang menyokong kepada penggunaan kenderaan mesra alam. (cth: kemudahan stesen pengecasan kenderaan elektrik)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_5_1_2_option_1',
              'label' => 'Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_5_1_2_option_2',
              'label' => 'Disediakan Berbayar',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_5_1_2_option_3',
              'label' => 'Disediakan Percuma',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_5_1_2_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.5.1.3' => 
        array (
          'code' => '5.5.1.3',
          'question' => 'Adakah di PTJ anda menggalakan berkongsi kereta dan menggunakan kenderaan mobiliti mikro (micromobility)?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_5_1_3_option_1',
              'label' => 'Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_5_1_3_option_2',
              'label' => 'Ada Perancangan',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_5_1_3_option_3',
              'label' => 'Ada Perancangan & Pemantauan Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_5_1_3_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.5.1.4' => 
        array (
          'code' => '5.5.1.4',
          'question' => 'Fakulti menyediakan kemudahan tempat meletak basikal?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_5_1_4_option_1',
              'label' => 'Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_5_1_4_option_2',
              'label' => 'Ada Perancangan',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_5_1_4_option_3',
              'label' => 'Ada & Pemantauan Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_5_1_4_option_4',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.5.2.1' => 
        array (
          'code' => '5.5.2.1',
          'question' => 'Fakulti mempunyai kemudahan pejalan kaki yang selamat dan selesa serta mempamerkan peta pandu arah yang tepat',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_5_2_1_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_5_2_1_option_2',
              'label' => 'Ya',
              'score' => 2.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_5_2_1_option_3',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '5.5.2.2' => 
        array (
          'code' => '5.5.2.2',
          'question' => 'Fakulti menyediakan susur pejalan kaki berbumbung yang selamat untuk semua kategori pengguna (universal design - rekabentuk sejagat)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'alam_5_5_2_2_option_1',
              'label' => 'Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'alam_5_5_2_2_option_2',
              'label' => 'Ya & Bukti',
              'score' => 2.0,
            ),
            2 => 
            array (
              'code' => 'alam_5_5_2_2_option_3',
              'label' => 'Penerangan',
              'score' => 1.0,
            ),
            3 => 
            array (
              'code' => 'alam_5_5_2_2_option_4',
              'label' => 'Penerangan - JUMLAH MARKAH',
              'score' => 0.0,
            ),
          ),
        ),
      ),
      'max' => 100.0,
    ),
    'kesejahteraan' => 
    array (
      'order' => 6,
      'label' => 'BAHAGIAN 6: KESEJAHTERAAN',
      'subsections' => 
      array (
        '6.1 Inisiatif Bagi Golongan Kelainan Upaya / special need' => 
        array (
          '6.1.1' => 
          array (
            'code' => '6.1.1',
            'question' => 'Adakah fakulti anda menyediakan keperluan kemudahan untuk orang kurang upaya, wanita mengandung / orang tua / berisiko? (cth : lif, tandas, pelepasan rawatan dll)',
            'max' => 4.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'kesejahteraan_6_1_1_option_1',
                'label' => 'Tidak - Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'kesejahteraan_6_1_1_option_2',
                'label' => 'Ya & Bukti - Google Drive - Ya & Bukti - Google Drive',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'kesejahteraan_6_1_1_option_3',
                'label' => 'Ya & Bukti - Link Website - Ya & Bukti - Link Website',
                'score' => 3.0,
              ),
              3 => 
              array (
                'code' => 'kesejahteraan_6_1_1_option_4',
                'label' => 'Penerangan - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '6.1.2' => 
          array (
            'code' => '6.1.2',
            'question' => 'Adakah PTJ anda mempunyai laluan orang kelainan upaya (OKU)?
i. laluan
ii. Tandas',
            'max' => 4.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'kesejahteraan_6_1_2_option_1',
                'label' => 'Tiada - Tiada',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'kesejahteraan_6_1_2_option_2',
                'label' => 'Ada & Bukti - Ada & Bukti',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'kesejahteraan_6_1_2_option_3',
                'label' => 'Ada, Selamat & Bukti - Ada, Selamat & Bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'kesejahteraan_6_1_2_option_4',
                'label' => 'Ada, selamat, sesuai bagi OKU & Bukti - Ada, selamat, sesuai bagi OKU & Bukti',
                'score' => 3.0,
              ),
              4 => 
              array (
                'code' => 'kesejahteraan_6_1_2_option_5',
                'label' => 'Penerangan - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
        ),
        '6.2 Kesejahteraan' => 
        array (
          '6.2.1' => 
          array (
            'code' => '6.2.1',
            'question' => 'Fakulti menyediakan kemudahan/fasiliti sukan dan kesihatan untuk pelajar dan staf (cth : alat senaman ringkas, alat penimbang berat, kit pertolongan kecemasan dll)',
            'max' => 4.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'kesejahteraan_6_2_1_option_1',
                'label' => 'Tidak - Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'kesejahteraan_6_2_1_option_2',
                'label' => 'Ya & Bukti - Google Drive - Ya & Bukti - Google Drive',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'kesejahteraan_6_2_1_option_3',
                'label' => 'Ya & Bukti - Link Website - Ya & Bukti - Link Website',
                'score' => 3.0,
              ),
              3 => 
              array (
                'code' => 'kesejahteraan_6_2_1_option_4',
                'label' => 'Penerangan - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '6.2.2' => 
          array (
            'code' => '6.2.2',
            'question' => 'Fakulti menyediakan perkhidmatan sokongan untuk individu kurang upaya. (contohnya, pembantu peribadi, jurubahasa atau lain-lain sokongan)',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'kesejahteraan_6_2_2_option_1',
                'label' => 'Tidak - Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'kesejahteraan_6_2_2_option_2',
                'label' => 'Ya & Bukti - Google Drive - Ya & Bukti - Google Drive',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'kesejahteraan_6_2_2_option_3',
                'label' => 'Ya & Bukti - Link Website - Ya & Bukti - Link Website',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'kesejahteraan_6_2_2_option_4',
                'label' => 'Penerangan - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '6.2.3' => 
          array (
            'code' => '6.2.3',
            'question' => 'Senaraikan jumlah inisiatif program kesihatan dan kesejahteraan yang dilaksanakan di fakulti bekerjasama dengan institusi kesihatan tempatan, kebangsaan, atau global untuk meningkatkan hasil kesihatan dan kesejahteraan (ini termasuk program yang memfokuskan kepada kesihatan dan kesejahteraan wanita)',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'kesejahteraan_6_2_3_option_1',
                'label' => 'Tidak - Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'kesejahteraan_6_2_3_option_2',
                'label' => 'Ada tetapi tiada bukti - Ada tetapi tiada bukti',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'kesejahteraan_6_2_3_option_3',
                'label' => 'Ya & Bukti - Ya & Bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'kesejahteraan_6_2_3_option_4',
                'label' => 'Penerangan - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '6.2.4' => 
          array (
            'code' => '6.2.4',
            'question' => 'Fakulti menyediakan akses kepada pelajar dan staf untuk sokongan kesihatan mental.',
            'max' => 4.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'kesejahteraan_6_2_4_option_1',
                'label' => 'Tidak - Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'kesejahteraan_6_2_4_option_2',
                'label' => 'Ada tetapi tiada bukti - Ada tetapi tiada bukti',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'kesejahteraan_6_2_4_option_3',
                'label' => 'Ya & Bukti - Ya & Bukti',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'kesejahteraan_6_2_4_option_4',
                'label' => 'Penerangan - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '6.2.5' => 
          array (
            'code' => '6.2.5',
            'question' => 'Fakulti menyediakan keperluan kebajikan staf serta program pengisian kerohanian (cth : kelab kebajikan / aktiviti sukarelawan staf atau pelajar, bacaan doa dll )',
            'max' => 4.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'kesejahteraan_6_2_5_option_1',
                'label' => 'Tidak - Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'kesejahteraan_6_2_5_option_2',
                'label' => 'Ada tetapi tiada bukti - Ada tetapi tiada bukti',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'kesejahteraan_6_2_5_option_3',
                'label' => 'Ya & Bukti - Ya & Bukti',
                'score' => 3.0,
              ),
              3 => 
              array (
                'code' => 'kesejahteraan_6_2_5_option_4',
                'label' => 'Penerangan - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '6.2.6' => 
          array (
            'code' => '6.2.6',
            'question' => 'Fakulti menyediakan akses/ intervensi untuk mengatasi masalah kelaparan di kalangan pelajar dan kakitangan (contohnya: kafeteria, mesin menjual makanan, food bank, pantri dll)',
            'max' => 4.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'kesejahteraan_6_2_6_option_1',
                'label' => 'Tidak - Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'kesejahteraan_6_2_6_option_2',
                'label' => 'Ya & Bukti - Google Drive - Ya & Bukti - Google Drive',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'kesejahteraan_6_2_6_option_3',
                'label' => 'Ya & Bukti - Link Website - Ya & Bukti - Link Website',
                'score' => 3.0,
              ),
              3 => 
              array (
                'code' => 'kesejahteraan_6_2_6_option_4',
                'label' => 'Penerangan - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '6.2.7' => 
          array (
            'code' => '6.2.7',
            'question' => 'Fakulti menyediakan fasiliti minuman secara percuma untuk pelajar, kakitangan, dan pelawat (cth, COWAY, CUCKOO atau lain-lain)',
            'max' => 4.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'kesejahteraan_6_2_7_option_1',
                'label' => 'Tidak - Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'kesejahteraan_6_2_7_option_2',
                'label' => 'Ya & Bukti - Google Drive - Ya & Bukti - Google Drive',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'kesejahteraan_6_2_7_option_3',
                'label' => 'Ya & Bukti - Link Website - Ya & Bukti - Link Website',
                'score' => 3.0,
              ),
              3 => 
              array (
                'code' => 'kesejahteraan_6_2_7_option_4',
                'label' => 'Penerangan - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '6.2.8' => 
          array (
            'code' => '6.2.8',
            'question' => 'Bagaimana PTJ anda menyokong amalan yang mampan untuk mengurangkan pembaziran makanan?',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'kesejahteraan_6_2_8_option_1',
                'label' => 'Tidak - Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'kesejahteraan_6_2_8_option_2',
                'label' => 'Ya & Bukti - Google Drive - Ya & Bukti - Google Drive',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'kesejahteraan_6_2_8_option_3',
                'label' => 'Ya & Bukti - Link Website - Ya & Bukti - Link Website',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'kesejahteraan_6_2_8_option_4',
                'label' => 'Penerangan - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
          '6.2.9' => 
          array (
            'code' => '6.2.9',
            'question' => 'Senaraikan langkah-langkah yang telah diambil oleh jabatan untuk memastikan kesejahteraan fizikal dan mental staf di pejabat?',
            'max' => 3.0,
            'options' => 
            array (
              0 => 
              array (
                'code' => 'kesejahteraan_6_2_9_option_1',
                'label' => 'Tidak - Tidak',
                'score' => 0.0,
              ),
              1 => 
              array (
                'code' => 'kesejahteraan_6_2_9_option_2',
                'label' => 'Ya & Bukti - Google Drive - Ya & Bukti - Google Drive',
                'score' => 1.0,
              ),
              2 => 
              array (
                'code' => 'kesejahteraan_6_2_9_option_3',
                'label' => 'Ya & Bukti - Link Website - Ya & Bukti - Link Website',
                'score' => 2.0,
              ),
              3 => 
              array (
                'code' => 'kesejahteraan_6_2_9_option_4',
                'label' => 'Penerangan - Penerangan',
                'score' => 1.0,
              ),
            ),
          ),
        ),
      ),
      'indicators' => 
      array (
        'kesejahteraan_6_1_1' => 
        array (
          'code' => '6.1.1',
          'question' => 'Adakah fakulti anda menyediakan keperluan kemudahan untuk orang kurang upaya, wanita mengandung / orang tua / berisiko? (cth : lif, tandas, pelepasan rawatan dll)',
          'max' => 4.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'kesejahteraan_6_1_1_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'kesejahteraan_6_1_1_option_2',
              'label' => 'Ya & Bukti - Google Drive - Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'kesejahteraan_6_1_1_option_3',
              'label' => 'Ya & Bukti - Link Website - Ya & Bukti - Link Website',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'kesejahteraan_6_1_1_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'kesejahteraan_6_1_2' => 
        array (
          'code' => '6.1.2',
          'question' => 'Adakah PTJ anda mempunyai laluan orang kelainan upaya (OKU)?
i. laluan
ii. Tandas',
          'max' => 4.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'kesejahteraan_6_1_2_option_1',
              'label' => 'Tiada - Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'kesejahteraan_6_1_2_option_2',
              'label' => 'Ada & Bukti - Ada & Bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'kesejahteraan_6_1_2_option_3',
              'label' => 'Ada, Selamat & Bukti - Ada, Selamat & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'kesejahteraan_6_1_2_option_4',
              'label' => 'Ada, selamat, sesuai bagi OKU & Bukti - Ada, selamat, sesuai bagi OKU & Bukti',
              'score' => 3.0,
            ),
            4 => 
            array (
              'code' => 'kesejahteraan_6_1_2_option_5',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'kesejahteraan_6_2_1' => 
        array (
          'code' => '6.2.1',
          'question' => 'Fakulti menyediakan kemudahan/fasiliti sukan dan kesihatan untuk pelajar dan staf (cth : alat senaman ringkas, alat penimbang berat, kit pertolongan kecemasan dll)',
          'max' => 4.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'kesejahteraan_6_2_1_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'kesejahteraan_6_2_1_option_2',
              'label' => 'Ya & Bukti - Google Drive - Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'kesejahteraan_6_2_1_option_3',
              'label' => 'Ya & Bukti - Link Website - Ya & Bukti - Link Website',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'kesejahteraan_6_2_1_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'kesejahteraan_6_2_2' => 
        array (
          'code' => '6.2.2',
          'question' => 'Fakulti menyediakan perkhidmatan sokongan untuk individu kurang upaya. (contohnya, pembantu peribadi, jurubahasa atau lain-lain sokongan)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'kesejahteraan_6_2_2_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'kesejahteraan_6_2_2_option_2',
              'label' => 'Ya & Bukti - Google Drive - Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'kesejahteraan_6_2_2_option_3',
              'label' => 'Ya & Bukti - Link Website - Ya & Bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'kesejahteraan_6_2_2_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'kesejahteraan_6_2_3' => 
        array (
          'code' => '6.2.3',
          'question' => 'Senaraikan jumlah inisiatif program kesihatan dan kesejahteraan yang dilaksanakan di fakulti bekerjasama dengan institusi kesihatan tempatan, kebangsaan, atau global untuk meningkatkan hasil kesihatan dan kesejahteraan (ini termasuk program yang memfokuskan kepada kesihatan dan kesejahteraan wanita)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'kesejahteraan_6_2_3_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'kesejahteraan_6_2_3_option_2',
              'label' => 'Ada tetapi tiada bukti - Ada tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'kesejahteraan_6_2_3_option_3',
              'label' => 'Ya & Bukti - Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'kesejahteraan_6_2_3_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'kesejahteraan_6_2_4' => 
        array (
          'code' => '6.2.4',
          'question' => 'Fakulti menyediakan akses kepada pelajar dan staf untuk sokongan kesihatan mental.',
          'max' => 4.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'kesejahteraan_6_2_4_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'kesejahteraan_6_2_4_option_2',
              'label' => 'Ada tetapi tiada bukti - Ada tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'kesejahteraan_6_2_4_option_3',
              'label' => 'Ya & Bukti - Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'kesejahteraan_6_2_4_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'kesejahteraan_6_2_5' => 
        array (
          'code' => '6.2.5',
          'question' => 'Fakulti menyediakan keperluan kebajikan staf serta program pengisian kerohanian (cth : kelab kebajikan / aktiviti sukarelawan staf atau pelajar, bacaan doa dll )',
          'max' => 4.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'kesejahteraan_6_2_5_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'kesejahteraan_6_2_5_option_2',
              'label' => 'Ada tetapi tiada bukti - Ada tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'kesejahteraan_6_2_5_option_3',
              'label' => 'Ya & Bukti - Ya & Bukti',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'kesejahteraan_6_2_5_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'kesejahteraan_6_2_6' => 
        array (
          'code' => '6.2.6',
          'question' => 'Fakulti menyediakan akses/ intervensi untuk mengatasi masalah kelaparan di kalangan pelajar dan kakitangan (contohnya: kafeteria, mesin menjual makanan, food bank, pantri dll)',
          'max' => 4.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'kesejahteraan_6_2_6_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'kesejahteraan_6_2_6_option_2',
              'label' => 'Ya & Bukti - Google Drive - Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'kesejahteraan_6_2_6_option_3',
              'label' => 'Ya & Bukti - Link Website - Ya & Bukti - Link Website',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'kesejahteraan_6_2_6_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'kesejahteraan_6_2_7' => 
        array (
          'code' => '6.2.7',
          'question' => 'Fakulti menyediakan fasiliti minuman secara percuma untuk pelajar, kakitangan, dan pelawat (cth, COWAY, CUCKOO atau lain-lain)',
          'max' => 4.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'kesejahteraan_6_2_7_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'kesejahteraan_6_2_7_option_2',
              'label' => 'Ya & Bukti - Google Drive - Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'kesejahteraan_6_2_7_option_3',
              'label' => 'Ya & Bukti - Link Website - Ya & Bukti - Link Website',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'kesejahteraan_6_2_7_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'kesejahteraan_6_2_8' => 
        array (
          'code' => '6.2.8',
          'question' => 'Bagaimana PTJ anda menyokong amalan yang mampan untuk mengurangkan pembaziran makanan?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'kesejahteraan_6_2_8_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'kesejahteraan_6_2_8_option_2',
              'label' => 'Ya & Bukti - Google Drive - Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'kesejahteraan_6_2_8_option_3',
              'label' => 'Ya & Bukti - Link Website - Ya & Bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'kesejahteraan_6_2_8_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        'kesejahteraan_6_2_9' => 
        array (
          'code' => '6.2.9',
          'question' => 'Senaraikan langkah-langkah yang telah diambil oleh jabatan untuk memastikan kesejahteraan fizikal dan mental staf di pejabat?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'kesejahteraan_6_2_9_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'kesejahteraan_6_2_9_option_2',
              'label' => 'Ya & Bukti - Google Drive - Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'kesejahteraan_6_2_9_option_3',
              'label' => 'Ya & Bukti - Link Website - Ya & Bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'kesejahteraan_6_2_9_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
      ),
      'marking_code_map' => 
      array (
        '6.1.1' => 
        array (
          'code' => '6.1.1',
          'question' => 'Adakah fakulti anda menyediakan keperluan kemudahan untuk orang kurang upaya, wanita mengandung / orang tua / berisiko? (cth : lif, tandas, pelepasan rawatan dll)',
          'max' => 4.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'kesejahteraan_6_1_1_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'kesejahteraan_6_1_1_option_2',
              'label' => 'Ya & Bukti - Google Drive - Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'kesejahteraan_6_1_1_option_3',
              'label' => 'Ya & Bukti - Link Website - Ya & Bukti - Link Website',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'kesejahteraan_6_1_1_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '6.1.2' => 
        array (
          'code' => '6.1.2',
          'question' => 'Adakah PTJ anda mempunyai laluan orang kelainan upaya (OKU)?
i. laluan
ii. Tandas',
          'max' => 4.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'kesejahteraan_6_1_2_option_1',
              'label' => 'Tiada - Tiada',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'kesejahteraan_6_1_2_option_2',
              'label' => 'Ada & Bukti - Ada & Bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'kesejahteraan_6_1_2_option_3',
              'label' => 'Ada, Selamat & Bukti - Ada, Selamat & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'kesejahteraan_6_1_2_option_4',
              'label' => 'Ada, selamat, sesuai bagi OKU & Bukti - Ada, selamat, sesuai bagi OKU & Bukti',
              'score' => 3.0,
            ),
            4 => 
            array (
              'code' => 'kesejahteraan_6_1_2_option_5',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '6.2.1' => 
        array (
          'code' => '6.2.1',
          'question' => 'Fakulti menyediakan kemudahan/fasiliti sukan dan kesihatan untuk pelajar dan staf (cth : alat senaman ringkas, alat penimbang berat, kit pertolongan kecemasan dll)',
          'max' => 4.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'kesejahteraan_6_2_1_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'kesejahteraan_6_2_1_option_2',
              'label' => 'Ya & Bukti - Google Drive - Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'kesejahteraan_6_2_1_option_3',
              'label' => 'Ya & Bukti - Link Website - Ya & Bukti - Link Website',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'kesejahteraan_6_2_1_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '6.2.2' => 
        array (
          'code' => '6.2.2',
          'question' => 'Fakulti menyediakan perkhidmatan sokongan untuk individu kurang upaya. (contohnya, pembantu peribadi, jurubahasa atau lain-lain sokongan)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'kesejahteraan_6_2_2_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'kesejahteraan_6_2_2_option_2',
              'label' => 'Ya & Bukti - Google Drive - Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'kesejahteraan_6_2_2_option_3',
              'label' => 'Ya & Bukti - Link Website - Ya & Bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'kesejahteraan_6_2_2_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '6.2.3' => 
        array (
          'code' => '6.2.3',
          'question' => 'Senaraikan jumlah inisiatif program kesihatan dan kesejahteraan yang dilaksanakan di fakulti bekerjasama dengan institusi kesihatan tempatan, kebangsaan, atau global untuk meningkatkan hasil kesihatan dan kesejahteraan (ini termasuk program yang memfokuskan kepada kesihatan dan kesejahteraan wanita)',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'kesejahteraan_6_2_3_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'kesejahteraan_6_2_3_option_2',
              'label' => 'Ada tetapi tiada bukti - Ada tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'kesejahteraan_6_2_3_option_3',
              'label' => 'Ya & Bukti - Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'kesejahteraan_6_2_3_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '6.2.4' => 
        array (
          'code' => '6.2.4',
          'question' => 'Fakulti menyediakan akses kepada pelajar dan staf untuk sokongan kesihatan mental.',
          'max' => 4.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'kesejahteraan_6_2_4_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'kesejahteraan_6_2_4_option_2',
              'label' => 'Ada tetapi tiada bukti - Ada tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'kesejahteraan_6_2_4_option_3',
              'label' => 'Ya & Bukti - Ya & Bukti',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'kesejahteraan_6_2_4_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '6.2.5' => 
        array (
          'code' => '6.2.5',
          'question' => 'Fakulti menyediakan keperluan kebajikan staf serta program pengisian kerohanian (cth : kelab kebajikan / aktiviti sukarelawan staf atau pelajar, bacaan doa dll )',
          'max' => 4.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'kesejahteraan_6_2_5_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'kesejahteraan_6_2_5_option_2',
              'label' => 'Ada tetapi tiada bukti - Ada tetapi tiada bukti',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'kesejahteraan_6_2_5_option_3',
              'label' => 'Ya & Bukti - Ya & Bukti',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'kesejahteraan_6_2_5_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '6.2.6' => 
        array (
          'code' => '6.2.6',
          'question' => 'Fakulti menyediakan akses/ intervensi untuk mengatasi masalah kelaparan di kalangan pelajar dan kakitangan (contohnya: kafeteria, mesin menjual makanan, food bank, pantri dll)',
          'max' => 4.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'kesejahteraan_6_2_6_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'kesejahteraan_6_2_6_option_2',
              'label' => 'Ya & Bukti - Google Drive - Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'kesejahteraan_6_2_6_option_3',
              'label' => 'Ya & Bukti - Link Website - Ya & Bukti - Link Website',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'kesejahteraan_6_2_6_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '6.2.7' => 
        array (
          'code' => '6.2.7',
          'question' => 'Fakulti menyediakan fasiliti minuman secara percuma untuk pelajar, kakitangan, dan pelawat (cth, COWAY, CUCKOO atau lain-lain)',
          'max' => 4.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'kesejahteraan_6_2_7_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'kesejahteraan_6_2_7_option_2',
              'label' => 'Ya & Bukti - Google Drive - Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'kesejahteraan_6_2_7_option_3',
              'label' => 'Ya & Bukti - Link Website - Ya & Bukti - Link Website',
              'score' => 3.0,
            ),
            3 => 
            array (
              'code' => 'kesejahteraan_6_2_7_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '6.2.8' => 
        array (
          'code' => '6.2.8',
          'question' => 'Bagaimana PTJ anda menyokong amalan yang mampan untuk mengurangkan pembaziran makanan?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'kesejahteraan_6_2_8_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'kesejahteraan_6_2_8_option_2',
              'label' => 'Ya & Bukti - Google Drive - Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'kesejahteraan_6_2_8_option_3',
              'label' => 'Ya & Bukti - Link Website - Ya & Bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'kesejahteraan_6_2_8_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
        '6.2.9' => 
        array (
          'code' => '6.2.9',
          'question' => 'Senaraikan langkah-langkah yang telah diambil oleh jabatan untuk memastikan kesejahteraan fizikal dan mental staf di pejabat?',
          'max' => 3.0,
          'options' => 
          array (
            0 => 
            array (
              'code' => 'kesejahteraan_6_2_9_option_1',
              'label' => 'Tidak - Tidak',
              'score' => 0.0,
            ),
            1 => 
            array (
              'code' => 'kesejahteraan_6_2_9_option_2',
              'label' => 'Ya & Bukti - Google Drive - Ya & Bukti - Google Drive',
              'score' => 1.0,
            ),
            2 => 
            array (
              'code' => 'kesejahteraan_6_2_9_option_3',
              'label' => 'Ya & Bukti - Link Website - Ya & Bukti - Link Website',
              'score' => 2.0,
            ),
            3 => 
            array (
              'code' => 'kesejahteraan_6_2_9_option_4',
              'label' => 'Penerangan - Penerangan',
              'score' => 1.0,
            ),
          ),
        ),
      ),
      'max' => 40.0,
    ),
  ),
);
