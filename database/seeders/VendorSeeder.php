<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Demography;
use App\Models\Company;
use Illuminate\Database\Seeder;
use App\Models\CustomerAndVendor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;

class VendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vendors = [
            ['name' => 'A & N Engineering Solutions', 'address' => '1120 Q BLOCK, JOHAR TOWN,'],
            ['name' => 'A K Traders', 'address' => ''],
            ['name' => 'Aamir Arshad', 'address' => 'MANGLA'],
            ['name' => 'Abdul Jabbar', 'address' => 'JINNAH'],
            ['name' => 'Abdul Khaliq (Azs-442)', 'address' => 'JINNAH SITE'],
            ['name' => 'Abdul Latif And Company', 'address' => ''],
            ['name' => 'Af Brothers (Private) Limited', 'address' => 'OFC NO 111, BHATTI RAJPUT PLAZA MAIN SERVICE ROAD, GANGAL EAST, GHOURI TOWN, ISB'],
            ['name' => 'Afko Global Engineering (Pvt) Ltd', 'address' => ''],
            ['name' => 'Ahmad Rtk - Gps', 'address' => ''],
            ['name' => 'Ahmed Ali (Civil Work)', 'address' => 'NANKANA SAHIB'],
            ['name' => 'Al-Jami Farm', 'address' => 'RAWALPINDI'],
            ['name' => 'Alfazal Electrical Engineering Industry (Pvt) Ltd', 'address' => 'PLOT NO. 7/1, MAQSOODAN PURA, RAHIM BUKSH ROAD, DAROGAWALA, GT ROAD'],
            ['name' => 'Ali Abbas Khan', 'address' => ''],
            ['name' => 'Ali Hassan', 'address' => 'MANGLA'],
            ['name' => 'Altaf Ahmed', 'address' => ''],
            ['name' => 'Altaf Hussain (Design Structure)', 'address' => ''],
            ['name' => 'Armad Masood Ppf', 'address' => ''],
            ['name' => 'Amarc Engineering And Construction Company', 'address' => ''],
            ['name' => 'Amarc Engineering And Construction Company (Civil Work)', 'address' => ''],
            ['name' => 'Amg', 'address' => ''],
            ['name' => 'Amir Civil Work Hbcc', 'address' => ''],
            ['name' => 'Anfa Logistics', 'address' => 'OFFICE NO. 1, FIRST FLOOR, CROWN PLAZA, AIR PORT HOUSING SOCIETY'],
            ['name' => 'Asia Insurance Company Ltd', 'address' => ''],
            ['name' => 'Astronergy New Energy Technology (Singapur) Pte Ltd', 'address' => ''],
            ['name' => 'Atlas Insurance', 'address' => ''],
            ['name' => 'Awan Distribution Fze', 'address' => 'P5-ELOB, OFFICE NO. E-20F-34, HAMRIAYH FREE ZONE, SHARJAH, UAE'],
            ['name' => 'Baba International', 'address' => 'OFFICE NO. 4, MEZZANINE FLOOR, CHENAB CENTER, JINNAH AVENUE, BLUE AREA'],
            ['name' => 'Bolt And Volt Pvt Ltd', 'address' => 'HOUSE NO. 298, TARIQ BLOCK, GARDEN TOWN'],
            ['name' => 'Business It Solutions', 'address' => ''],
            ['name' => 'Butt Steel', 'address' => 'SHOP NO. 5, BEHIND CITY KOTWALI, LANDA BAZAR'],
            ['name' => 'Camille Bauer Metara Watt Ag', 'address' => 'SWITZERLAND'],
            ['name' => 'Cdigital Global Uae - Vendor', 'address' => ''],
            ['name' => 'Cognitive Solutions Pvt Ltd', 'address' => ''],
            ['name' => 'Comrades Panning And Design Consultants (Pvt) Ltd', 'address' => 'STREET NO. 4, ABU-BAKAR ROAD, BUND ROAD'],
            ['name' => 'Deen Enterprises', 'address' => ''],
            ['name' => 'Dhl', 'address' => ''],
            ['name' => 'Dhl Pakistan (Pvt) Limited', 'address' => ''],
            ['name' => 'E4 Traders', 'address' => 'OFFICE NO. 4, 5TH FLOOR, SHAIKH MARKET, BULL ROAD'],
            ['name' => 'East West Insurance Co. Ltd.', 'address' => '401-404, BLOCK B, 4TH FLOOR, LAKSON SQUARE BUILDING NO.3, SARWAR SHAHEED ROAD'],
            ['name' => 'Electro Mechanical Engineering Services', 'address' => 'PLOT NO. 03, GULSHAN-E-REHMAN, SHER ALI ROAD'],
            ['name' => 'Enginative Solutions', 'address' => ''],
            ['name' => 'Enterprises Agency', 'address' => 'SUITE #1007, 10TH FLOOR, PARK AVENUE, BLOCK 6, PECHS, SHAHRAH-E-FAISAL'],
            ['name' => 'Fam Computer Marketing Fze', 'address' => 'OFFICE NO. 401, SMJ BUILDING, DAMACUS STREET, DUBAI'],
            ['name' => 'Faqir Muhammad Jatoi', 'address' => 'DOMINO PIZZA SAME BUILDING, CLIFTON'],
            ['name' => 'Farhan Hassan Farooq', 'address' => 'HOUSE NO. 189-B, MOHALLAH GARDEN BLOCK, NEW GARDAN TOWN'],
            ['name' => 'Fast Cables Limited', 'address' => '192-Y, COMMERCIAL AREA, PHASE 3, DHA'],
            ['name' => 'Fel Power', 'address' => 'OFFICE NO. 2, SHOP NO 1 & 2, JAVED PLAZA, DAV COLLEGE ROAD'],
            ['name' => 'Fitness Factory', 'address' => 'SHOP #3, 6-C, 4TH ZAMZAMA COMMERCIAL LANE, PHASE V, DHA'],
            ['name' => 'Friends Corporation', 'address' => '12D, BEWAL PLAZA, BLUE AREA'],
            ['name' => 'Ghory Enterprises', 'address' => ''],
            ['name' => 'Ghulam Yasin', 'address' => 'HEAD ISLAM'],
            ['name' => 'Google Workspace Pakistan', 'address' => '402, BLOCK D2, PHASE 1, JOHAR TOWN'],
            ['name' => 'Greens Leaves (Pvt) Ltd', 'address' => ''],
            ['name' => 'Gsi (Geotechnical And Structural Instrumentation)', 'address' => 'GALI 2, MOH EALHI BAKHSH COLONY MIAN CHANNU DISTRICT KHANEWAL'],
            ['name' => 'Gul Construction (Civil Work)', 'address' => ''],
            ['name' => 'Ha.Com', 'address' => 'LG-14B, HAFEEZ CENTER, GULBERG III'],
            ['name' => 'Habib Insurance Company Ltd', 'address' => ''],
            ['name' => 'Haider Ali (Civil Work)', 'address' => ''],
            ['name' => 'Hashim Transport', 'address' => ''],
            ['name' => 'Hasnat And Company', 'address' => ''],
            ['name' => 'Hengstler Gmbh', 'address' => 'GERMANY'],
            ['name' => 'Huma Enterprise', 'address' => '127-JEHLUM BLOCK, CHINAR BAGH, RAIWIND ROAD'],
            ['name' => 'Hunarmand Furnishing (Pvt) Ltd', 'address' => 'SHAMSHABAD'],
            ['name' => 'Hydroplast Pvt Limited', 'address' => ''],
            ['name' => 'I.S Redimix Concrete', 'address' => ''],
            ['name' => 'Icon Power Solutions', 'address' => '6, GROUND FLOOR, BLOCK 106, WESR ROYAL CENTER, FAZAL E HAQ ROAD, BLUE AREA'],
            ['name' => 'Ideal Electric Store', 'address' => 'A-54, SHOP NO 3, CHAUDHARY ELECTRIC MARKET, JINNAH ROAD'],
            ['name' => 'Ideal Home Interiors', 'address' => ''],
            ['name' => 'Iftikhar Ahmed Bhutta', 'address' => 'KHANKI'],
            ['name' => 'Inshipping Private Limited', 'address' => ''],
            ['name' => 'International Industries Ltd.', 'address' => ''],
            ['name' => 'Interwood Mobel (Private) Limited', 'address' => 'OPPOSITE DHA GATE 4 GT ROAD'],
            ['name' => 'It Network Solutions', 'address' => 'SUIT #408, 4TH FLOOR, AL-AMIN TOWER, NIPA CHORANGI, BLOCK 10, GULSHAN-E-IQBAL'],
            ['name' => 'Itechnologi Tracking Services (Pvt) Limited', 'address' => '9TH AND 10TH FLOOR, QM BUILDING, ROOMI STREET, BLOCK 7, CLIFTON'],
            ['name' => 'Jamal & Brothers', 'address' => 'PLOT NO. 80, 1 KM CHOWK, ISLAMABAD EXPRESS WAY'],
            ['name' => 'Jamal Pipe Industries (Pvt) Ltd', 'address' => '88 RAILWAY ROAD'],
            ['name' => 'Jcc Builders Pvt Ltd', 'address' => 'HANIF COUNCILOR STREET, RAWAT'],
            ['name' => 'Just Energy', 'address' => 'OFFICE NO. 25, 2ND FLOOR, ZULFIQAR CENTER, BRANDRETH ROAD'],
            ['name' => 'Zahid & Company', 'address' => ''],
            ['name' => 'Zain Corporation', 'address' => ''],
            ['name' => 'Zulfiqar Ahmed (Owner Lhr Off)', 'address' => ''],
            ['name' => 'Karakuram Tashal Enterprises (Cement)', 'address' => ''],
            ['name' => 'Kausar Tanveer', 'address' => ''],
            ['name' => 'Laiba Jamshed Dg Monitoring Office (Civil Work)', 'address' => ''],
            ['name' => 'Leading Edge Technologies', 'address' => ''],
            ['name' => 'Lex Elit Litigators And Legal Consultants', 'address' => 'HOUSE NO. 07, STREET NO. 32, SECTOR F-8/1,'],
            ['name' => 'Liaqat Ali (Civil Work)', 'address' => ''],
            ['name' => 'Lincoln Law Associates', 'address' => ''],
            ['name' => 'M. Jamal / Sayeda Noor', 'address' => 'SIDHNAI'],
            ['name' => 'M/S Rind Brothers', 'address' => 'TAUNSA'],
            ['name' => 'Malik Enterprises', 'address' => '188,SHAMSABAD, FAROOQ-E-AZAM ROAD, NEAR HASHMAT ALI COLLEGE, SHAFIQ UR REHMAN TOWN,'],
            ['name' => 'Malik Sikandar Hayat', 'address' => 'MUZAFAR GHAR'],
            ['name' => 'Manan Khan Rent A Car Irsa', 'address' => ''],
            ['name' => 'Master Offisys (Pvt) Ltd', 'address' => '19-1, GHUBERG 2, MINI MARKET,'],
            ['name' => 'Mecom Enterprises', 'address' => ''],
            ['name' => 'Mia Energy (Pvt) Ltd', 'address' => ''],
            ['name' => 'Mian Electronics', 'address' => 'PLOT @ 262/2, MALIK HASSAN AKHTAR ROAD, ST #3, INDUSTRIAL TRIANGLE, KAHUTA ROAD, HUMAK. SHOP NO. 1, 2, MIAN PLAZA, CHANDANI CHOWK, MURREE ROAD,'],
            ['name' => 'Mohammad Amin', 'address' => 'HEAD ISLAM'],
            ['name' => 'Muhammad Ajmal (Sindai)', 'address' => 'SINDAI'],
            ['name' => 'Muhammad Arshad', 'address' => 'TRIMMU'],
            ['name' => 'Muhammad Riaz (Civil Work)', 'address' => ''],
            ['name' => 'Muhammad Riaz / Bilal Haider (Civil Work)', 'address' => ''],
            ['name' => 'Muller & Phipps Pakistan (Private) Limited', 'address' => 'BLOCK NO 485, A & B, ADAMJEE ROAD, NEAR CMA OFFICE,'],
            ['name' => 'Na Brothers', 'address' => ''],
            ['name' => 'Naeem Abbas', 'address' => 'MIANWALI'],
            ['name' => 'Naeem Akhtar (Lea-7828)', 'address' => 'TAUNSA'],
            ['name' => 'Naleem Hayat', 'address' => ''],
            ['name' => 'New Gul Construction (Crbc Garge Kither Canel)', 'address' => ''],
            ['name' => 'Noor Home Interior (Abdul Rauf Haseeb)', 'address' => ''],
            ['name' => 'Nucleus Distribution Pvt Ltd', 'address' => 'A-215, LOWER GROUND FLOOR, KDA OFFICERS SOCIETY, DALMIA MAIN ROAD, NEAR TOTAL PETROL PUMP.'],
            ['name' => 'Office Empire', 'address' => 'GOLRA FURNITURE MARKET, H-13,'],
            ['name' => 'One Tech', 'address' => 'SUITE NO. LG-01, THE ONYX PLAZA, PLOT NO. 28/29, FECHS COMMERCIAL AREA, NOTHERN STRIP, SECTOR E-11/2,'],
            ['name' => 'Optimum Vision (Private) Limited', 'address' => 'PLOT NO. 36-C, ZULFIQAR COMMERCIAL STREET 4. PHASE VIIIA, DHA,'],
            ['name' => 'Pak Datacom Limited', 'address' => '3RD FLOOR, UMER PLAZA, JINNAH AVENUE, BLUE AREA,'],
            ['name' => 'Pak Electron Limited', 'address' => '14 KM, FEROZEPUR ROAD,'],
            ['name' => 'Pakistan Steel Re Rolling Mills', 'address' => ''],
            ['name' => 'Panazone Business System', 'address' => ''],
            ['name' => 'Planet Business Travel Service (Pvt) Ltd', 'address' => 'OFC | 36, SECOND FLOOR, TARNOL CENTRE, GT ROAD, TARNOL CHOWK,'],
            ['name' => 'Popular Rent A Car', 'address' => 'OFFICE NO. 2, 1ST FLOOR, MAIN PLAZA, NEAR MCB BANK, JOHAR TOWN,'],
            ['name' => 'Poshish Interiors (Pvt) Ltd', 'address' => ''],
            ['name' => 'Precision Engineering', 'address' => 'HAJI GARDEN, JARRA PARK, BAND ROAD,'],
            ['name' => 'Pure Food And Beverages Co. (Pvt) Ltd', 'address' => 'PLOT NO. 2, STREET NO. 13, GHORI GARDEN,'],
            ['name' => 'Rana Asif Ali', 'address' => 'BALLOKI'],
            ['name' => 'Rashid Ali', 'address' => 'PATTOKI'],
            ['name' => 'Ronaq Zaman Khan', 'address' => 'GHAZI SITE'],
            ['name' => 'Rooh Ullah (Bcu-159)', 'address' => 'BALLOKI'],
            ['name' => 'S.H. Camp Service', 'address' => '22-KM, MULTAN ROAD,'],
            ['name' => 'Saleem Raza', 'address' => ''],
            ['name' => 'Sami Corporation', 'address' => ''],
            ['name' => 'Sardar Engineering', 'address' => ''],
            ['name' => 'Satti International Elevators', 'address' => ''],
            ['name' => 'Shahani And Co.', 'address' => ''],
            ['name' => 'Shahjahan (Civil Work)', 'address' => ''],
            ['name' => 'Shahzeb Akram', 'address' => ''],
            ['name' => 'Shelton Hotel Irsa', 'address' => '101 AIRPORT SERVICE ROAD, FAZL TOWN, PHASE 1,'],
            ['name' => 'Shenzhen Balang Technology Co. Ltd', 'address' => 'SHENZHEN CHINA'],
            ['name' => 'Ship Troughl Ogistics', 'address' => 'SUITE @ 1007, 10TH FLOOR, PARK AVENUE, BLOCK 6, PECHS, SHAHRAH-E-FAISAL,'],
            ['name' => 'Shoukat Ali Khan (Trimmu)', 'address' => ''],
            ['name' => 'Shuja Ur Rehman Abid', 'address' => 'TRIMU'],
            ['name' => 'Siddique Sons', 'address' => ''],
            ['name' => 'Siemens Pakistan Engg. Co Ltd', 'address' => 'B-72, ESTATE AVENUE, PO BOX 7158,'],
            ['name' => 'Sika Pakistan (Pvt) Ltd', 'address' => ''],
            ['name' => 'Silicon Technologies', 'address' => 'OFFICE NO. 194-A2, PLOT 194, SHADMAN II,'],
            ['name' => 'Skyline Constructions (Civil Work)', 'address' => ''],
            ['name' => 'Sohail Khan', 'address' => ''],
            ['name' => 'Solutions Engineering (Pvt) Ltd', 'address' => '95-A, DHA PHASE 8, COMMERCIAL BROADWAY,'],
            ['name' => 'Solutions Engineering Pvt Ltd', 'address' => ''],
            ['name' => 'Standard Travel & Tours (Pvt) Ltd', 'address' => 'FAZAL-E-HAQ ROAD, BLUE AREA, ISLAMABAD'],
            ['name' => 'Sun Engineers', 'address' => 'CHIANWAII G.T. ROAD, GUJRANWALA'],
            ['name' => 'Tariq Electric (Pvt) Ltd', 'address' => 'OFFICE #4B, ATS CENTER, FAZAL-E-HAQ ROAD, BLUE AREA,'],
            ['name' => 'Tazeem Sons Internations Travel & Tours Service Pvt Ltd', 'address' => ''],
            ['name' => 'Tcs Logistics (Private) Limited', 'address' => ''],
            ['name' => 'The United Insurance Company Of Pakistan Ltd.', 'address' => ''],
            ['name' => 'The Vat Consultant', 'address' => 'OFFICE NO. 413, HAMSAH A BUILDING, KARAMA, DUBAI'],
            ['name' => 'Tns Technet Systems', 'address' => '40-B, RAMZAN PLAZA, BULE AREA,'],
            ['name' => 'Toyota Garden Motors (Pvt) Ltd', 'address' => 'NASEER ABAD, GULBERG III, FEROZ PUR ROAD,'],
            ['name' => 'Transworld Enterprises Services (Tes Pvt Ltd)', 'address' => ''],
            ['name' => 'United Auto Industries (Pvt) Ltd', 'address' => ''],
            ['name' => 'United Gypsum (Pvt) Ltd', 'address' => 'B-22, B-23 AND B-24, NORTH WESTERN INDUSTRIAL ZONE, PORT QASIM,'],
            ['name' => 'United Insurance Ltd.', 'address' => ''],
            ['name' => 'Urrays Engineering Bizarre', 'address' => '378 B, JUBILEE TOWN,'],
            ['name' => 'Usman Engineers', 'address' => 'PLOT 07A, ATTIQUE PLAZA STREET 138, G-13/4,'],
            ['name' => 'Vault Consulting', 'address' => ''],
            ['name' => 'Vega Instruments Middle East Lic', 'address' => 'DERA DUBAI'],
            ['name' => 'Vital Engineering', 'address' => 'PLOT 38, STREET 10, 1-9/2 INDUSTRIAL AREA,'],
            ['name' => 'Vital International', 'address' => ''],
            ['name' => 'Waqar Ahmed', 'address' => ''],
            ['name' => 'Zafar Traders', 'address' => ''],
        ];



        $comapanyId = Company::where('id', 3)->first()->id;

        // create new user for inserting bulk data
        $user = User::firstOrCreate(
            ['email' => 'dataadmin@cdigital.com'],
            [
                'name' => 'Data Admin',
                'username' => 'dataadmin',
                'password' => Hash::make('password'),
                'status' => 'ACTIVE',
                'company_id' => $comapanyId,
            ]
        );

        if (! $user->hasRole('Company DEO')) {
            $user->assignRole('Company DEO');
        }

        $demographies = Demography::all()->pluck('id')->toArray();

        foreach ($vendors as $vendor) {
            CustomerAndVendor::firstOrCreate(
                [
                    'name' => $vendor['name'],
                    'type' => 'VENDOR',
                ],
                [
                    'address' => $vendor['address'],
                    'phone_number' => '03000000000',
                    'company_id' => $user->company_id,
                    'country_id' => $demographies[0],
                    'city_id' => $demographies[2],
                    'created_by_id' => $user->id,
                    'updated_by_id' => $user->id,
                ]
            );
        }
    }
}
