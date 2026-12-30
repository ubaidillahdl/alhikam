<?php

namespace Database\Seeders;

use App\Models\Guardian;
use App\Models\Registration;
use App\Models\RegistrationPayment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PpdbSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $entries = [
            [
                'user' => [
                    'phone' => '087756202034',
                    'password' => '087756202034',
                ],
                'guardian' => [
                    'nik' => '3526131208700006',
                    'name' => 'UMAR FARUK',
                    'gender' => 'L',
                    'birth_place' => 'BANGKALAN',
                    'birth_date' => '1970-08-12',
                    'whatsapp_number' => '087756202034',
                    'relationship_status' => 'Ayah/Ibu Kandung',
                    'education_level' => 'SMP/Sederajat',
                    'occupation' => 'Tani',
                    'address' => "KAMPUNG LO'OTO/DUSUN GLUGUR",
                    'village' => 'DESA JANGKAR',
                    'district' => 'TANAH MERAH',
                    'regency' => 'BANGKALAN',
                    'province' => 'JAWA TIMUR',
                    'postal_code' => '69172',
                ],
                'students' => [
                    [
                        'student' => [
                            'nik' => '3526132308100001',
                            'family_card_number' => '3526130803110001',
                            'nisn' => '0108234501',
                            'bpjs_number' => '0002451890123',
                            'full_name' => 'SAIFUL JAMIL',
                            'nickname' => 'JAMIL',
                            'gender' => 'L',
                            'birth_place' => 'BANGKALAN',
                            'birth_date' => '2010-08-23',
                            'child_order' => 2,
                            'sibling_count' => 3,
                            'father_nik' => '3526131208700006',
                            'father_name' => 'UMAR FARUK',
                            'mother_nik' => '3526135007730001',
                            'mother_name' => 'HOSIYAH',
                            'medical_notes' => null,
                            'address' => "DESA JANGKAR LO'ORO",
                            'village' => 'DESA JANGKAR',
                            'district' => 'TANAH MERAH',
                            'regency' => 'BANGKALAN',
                            'province' => 'JAWA TIMUR',
                            'postal_code' => '69172',
                            'photo_path' => null,
                        ],
                        'registration' => [
                            'registration_number' => 'PPDB-2026-0001',
                            'school_level' => 'SMA',
                            'major' => null,
                            'origin_school' => 'SMPN 1 Tanah Merah',
                            'graduation_year' => 2026,
                            'uniform_size' => 'L',
                            'practice_uniform_size' => null,
                            'registration_type' => 'Tidak mondok',
                            'dorm_block' => null,
                            'agreed_at' => '2026-07-02 08:00:00',
                        ],
                        'registration_payments' => [
                            'school' => true,
                        ],
                    ],
                ],
            ],

            [
                'user' => [
                    'phone' => '087756202035',
                    'password' => '087756202035',
                ],
                'guardian' => [
                    'nik' => '3526020107850247',
                    'name' => 'MOCHTAR ABU FATIR',
                    'gender' => 'L',
                    'birth_place' => 'BANGKALAN',
                    'birth_date' => '1985-07-01',
                    'whatsapp_number' => '087756202035',
                    'relationship_status' => 'Ayah/Ibu Kandung',
                    'education_level' => 'Sarjana/Diploma',
                    'occupation' => 'Pegawai Negeri',
                    'address' => 'KALIMAS BARU 3 GG 11',
                    'village' => 'TANJUNG PERAK',
                    'district' => 'PABEAN CANTIAN',
                    'regency' => 'SURABAYA',
                    'province' => 'JAWA TIMUR',
                    'postal_code' => '60165',
                ],
                'students' => [
                    [
                        'student' => [
                            'nik' => '3758122410100001',
                            'family_card_number' => '3758121407140001',
                            'nisn' => '0101024882',
                            'bpjs_number' => '0002891123456',
                            'full_name' => 'IBNU HADI',
                            'nickname' => 'IBNU',
                            'gender' => 'L',
                            'birth_place' => 'GRESIK',
                            'birth_date' => '2010-10-24',
                            'child_order' => 1,
                            'sibling_count' => 2,
                            'father_nik' => '3526020107850247',
                            'father_name' => 'MOCHTAR ABU FATIR',
                            'mother_nik' => '3578124108880001',
                            'mother_name' => 'SUMRIYAH',
                            'medical_notes' => 'Maag',
                            'address' => 'KALIMAS BARU 3 GG 11',
                            'village' => 'TANJUNG PERAK',
                            'district' => 'PABEAN CANTIAN',
                            'regency' => 'SURABAYA',
                            'province' => 'JAWA TIMUR',
                            'postal_code' => '60165',
                            'photo_path' => null,
                        ],
                        'registration' => [
                            'registration_number' => 'PPDB-2026-0002',
                            'school_level' => 'SMK',
                            'major' => 'TKJ',
                            'origin_school' => 'MTs Negeri 2 Surabaya',
                            'graduation_year' => 2026,
                            'uniform_size' => 'M',
                            'practice_uniform_size' => 'M',
                            'registration_type' => 'Mondok',
                            'dorm_block' => 'Asrama Putra',
                            'agreed_at' => '2026-07-02 09:00:00',
                        ],
                        'registration_payments' => [
                            'school' => true,
                            'pondok' => true,
                        ],
                    ],
                ],
            ],

            [
                'user' => [
                    'phone' => '087756202036',
                    'password' => '087756202036',
                ],
                'guardian' => [
                    'nik' => '3526020705820007',
                    'name' => 'SUPARMAN',
                    'gender' => 'L',
                    'birth_place' => 'BANGKALAN',
                    'birth_date' => '1973-07-24',
                    'whatsapp_number' => '087756202034',
                    'relationship_status' => 'Ayah/Ibu Kandung',
                    'education_level' => 'SMP/Sederajat',
                    'occupation' => 'Wirausaha/Wiraswasta',
                    'address' => 'KELEYAN',
                    'village' => 'KELEYAN',
                    'district' => 'SOCAH',
                    'regency' => 'BANGKALAN',
                    'province' => 'JAWA TIMUR',
                    'postal_code' => '69161',
                ],
                'students' => [
                    [
                        'student' => [
                            'nik' => '3526024112090002',
                            'family_card_number' => '3526024112090002',
                            'nisn' => '0099547675',
                            'bpjs_number' => '0003112233445',
                            'full_name' => 'ROSMIYA NABILA',
                            'nickname' => 'NABILA',
                            'gender' => 'P',
                            'birth_place' => 'BANGKALAN',
                            'birth_date' => '2009-01-12',
                            'child_order' => 1,
                            'sibling_count' => 4,
                            'father_nik' => '3526020705820007',
                            'father_name' => 'SUPARMAN',
                            'mother_nik' => '3526027110880002',
                            'mother_name' => 'SITI MAULIDAH',
                            'medical_notes' => null,
                            'address' => 'KELEYAN',
                            'village' => 'KELEYAN',
                            'district' => 'SOCAH',
                            'regency' => 'BANGKALAN',
                            'province' => 'JAWA TIMUR',
                            'postal_code' => '69161',
                            'photo_path' => null,
                        ],
                        'registration' => [
                            'registration_number' => 'PPDB-2026-0003',
                            'school_level' => 'SMA',
                            'major' => null,
                            'origin_school' => 'SMP Al Hikam',
                            'graduation_year' => 2024,
                            'uniform_size' => 'S',
                            'practice_uniform_size' => null,
                            'registration_type' => 'Mondok',
                            'dorm_block' => 'Asrama Putri D',
                            'agreed_at' => '2026-04-27 08:30:00',
                        ],
                        'registration_payments' => [
                            'school' => true,
                            'pondok' => false,
                        ],
                    ],
                    [
                        'student' => [
                            'nik' => '3526025505120001',
                            'family_card_number' => '3526024112090002',
                            'nisn' => '0125547676',
                            'bpjs_number' => '0003112233446',
                            'full_name' => 'AULIA RAHMA',
                            'nickname' => 'AULIA',
                            'gender' => 'P',
                            'birth_place' => 'BANGKALAN',
                            'birth_date' => '2012-05-15',
                            'child_order' => 2,
                            'sibling_count' => 4,
                            'father_nik' => '3526020705820007',
                            'father_name' => 'SUPARMAN',
                            'mother_nik' => '3526027110880002',
                            'mother_name' => 'SITI MAULIDAH',
                            'medical_notes' => null,
                            'address' => 'KELEYAN',
                            'village' => 'KELEYAN',
                            'district' => 'SOCAH',
                            'regency' => 'BANGKALAN',
                            'province' => 'JAWA TIMUR',
                            'postal_code' => '69161',
                            'photo_path' => null,
                        ],
                        'registration' => [
                            'registration_number' => 'PPDB-2026-0004',
                            'school_level' => 'SMP',
                            'major' => null,
                            'origin_school' => 'SDN Keleyan 1',
                            'graduation_year' => 2026,
                            'uniform_size' => 'S',
                            'practice_uniform_size' => null,
                            'registration_type' => 'Tidak mondok',
                            'dorm_block' => null,
                            'agreed_at' => '2026-07-03 08:30:00',
                        ],
                        'registration_payments' => [
                            'school' => true,
                        ],
                    ],
                    [
                        'student' => [
                            'nik' => '3526024112090099',
                            'family_card_number' => '3526024112090099',
                            'nisn' => '0099547671',
                            'bpjs_number' => '0003112233445',
                            'full_name' => 'UBAIDILLAH',
                            'nickname' => 'UBED',
                            'gender' => 'L',
                            'birth_place' => 'BANGKALAN',
                            'birth_date' => '2002-05-10',
                            'child_order' => 5,
                            'sibling_count' => 6,
                            'father_nik' => '3526020705820007',
                            'father_name' => 'AMZE',
                            'mother_nik' => '3526027110880002',
                            'mother_name' => 'SALMA',
                            'medical_notes' => null,
                            'address' => 'KELEYAN',
                            'village' => 'KELEYAN',
                            'district' => 'SOCAH',
                            'regency' => 'BANGKALAN',
                            'province' => 'JAWA TIMUR',
                            'postal_code' => '69161',
                            'photo_path' => null,
                        ],
                        'registration' => [
                            'registration_number' => 'PPDB-2026-0009',
                            'school_level' => 'SMK',
                            'major' => 'TKJ',
                            'origin_school' => 'SMPN 1 Tragah',
                            'graduation_year' => 2017,
                            'uniform_size' => 'S',
                            'practice_uniform_size' => 'S',
                            'registration_type' => 'Mondok',
                            'dorm_block' => 'DELEM',
                            'agreed_at' => '2026-04-27 08:30:00',
                        ],
                        'registration_payments' => [
                            'school' => false,
                            'pondok' => false,
                        ],
                    ],
                ],
            ],
        ];

        DB::transaction(function () use ($entries) {
            foreach ($entries as $entry) {
                $user = User::query()->withTrashed()->updateOrCreate(
                    ['phone' => $entry['user']['phone']],
                    [
                        'password' => $entry['user']['password'],
                        'deleted_at' => null,
                    ]
                );

                $guardian = Guardian::query()->withTrashed()->updateOrCreate(
                    ['user_id' => $user->id],
                    array_merge($entry['guardian'], ['deleted_at' => null])
                );

                $students = $entry['students'] ?? [[
                    'student' => $entry['student'],
                    'registration' => $entry['registration'],
                    'registration_payments' => $entry['registration_payments'],
                ]];

                foreach ($students as $item) {
                    $student = Student::query()->withTrashed()->updateOrCreate(
                        [
                            'guardian_id' => $guardian->id,
                            'nik' => $item['student']['nik'],
                        ],
                        array_merge($item['student'], ['deleted_at' => null])
                    );

                    $registration = Registration::query()->withTrashed()->updateOrCreate(
                        ['student_id' => $student->id],
                        array_merge($item['registration'], ['deleted_at' => null])
                    );

                    foreach ($item['registration_payments'] as $paymentType => $isPaid) {
                        RegistrationPayment::query()->withTrashed()->updateOrCreate(
                            [
                                'registration_id' => $registration->id,
                                'payment_type' => $paymentType,
                            ],
                            [
                                'is_paid' => $isPaid,
                                'paid_at' => $isPaid ? now() : null,
                                'deleted_at' => null,
                            ]
                        );
                    }
                }
            }
        });
    }
}
