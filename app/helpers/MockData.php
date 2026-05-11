<?php
// app/Helpers/MockData.php

class MockData {

    private static array $provs = [
        'DKI JAKARTA','JAWA BARAT','JAWA TIMUR','JAWA TENGAH','SUMATERA UTARA',
        'SULAWESI SELATAN','BANTEN','DI YOGYAKARTA','KALIMANTAN TIMUR','BALI',
        'SUMATERA SELATAN','LAMPUNG','RIAU','ACEH','SUMATERA BARAT',
        'KALIMANTAN SELATAN','SULAWESI TENGAH','SULAWESI UTARA','MALUKU','PAPUA',
        'NUSA TENGGARA BARAT','NUSA TENGGARA TIMUR','KALIMANTAN BARAT','KALIMANTAN TENGAH',
        'BENGKULU','JAMBI','GORONTALO','SULAWESI TENGGARA','SULAWESI BARAT',
        'KEP. BANGKA BELITUNG','KEP. RIAU','MALUKU UTARA','PAPUA BARAT','KALIMANTAN UTARA',
    ];

    private static array $coords = [
        'DKI JAKARTA'=>[-6.200,106.816],'JAWA BARAT'=>[-6.889,107.640],'JAWA TIMUR'=>[-7.536,112.238],
        'JAWA TENGAH'=>[-7.150,110.140],'SUMATERA UTARA'=>[2.115,99.545],'SULAWESI SELATAN'=>[-3.662,119.974],
        'BANTEN'=>[-6.400,106.100],'DI YOGYAKARTA'=>[-7.797,110.371],'KALIMANTAN TIMUR'=>[1.340,116.419],
        'BALI'=>[-8.409,115.189],'SUMATERA SELATAN'=>[-3.320,103.914],'LAMPUNG'=>[-4.557,105.406],
        'RIAU'=>[0.293,101.706],'ACEH'=>[-4.695,96.749],'SUMATERA BARAT'=>[-0.739,100.800],
        'KALIMANTAN SELATAN'=>[-3.093,115.283],'SULAWESI TENGAH'=>[-1.431,121.445],'SULAWESI UTARA'=>[0.627,123.975],
        'MALUKU'=>[-3.238,130.145],'PAPUA'=>[-4.269,138.080],'NUSA TENGGARA BARAT'=>[-8.652,117.361],
        'NUSA TENGGARA TIMUR'=>[-8.657,121.079],'KALIMANTAN BARAT'=>[-0.278,111.474],'KALIMANTAN TENGAH'=>[-1.681,113.382],
        'BENGKULU'=>[-3.793,102.265],'JAMBI'=>[-1.610,103.612],'GORONTALO'=>[0.544,123.060],
        'SULAWESI TENGGARA'=>[-4.145,122.174],'SULAWESI BARAT'=>[-2.843,119.232],
        'KEP. BANGKA BELITUNG'=>[-2.741,106.440],'KEP. RIAU'=>[3.946,108.142],
        'MALUKU UTARA'=>[1.570,127.808],'PAPUA BARAT'=>[-1.336,133.174],'KALIMANTAN UTARA'=>[3.073,116.041],
    ];

    private static function ri(int $a, int $b): int { return rand($a, $b); }

    public static function kpi(): array {
        return [
            'total_hospitals' => 2873,
            'total_provinces' => 34,
            'total_beds'      => 312847,
            'total_services'  => 98432,
            'total_workforce' => 487291,
        ];
    }

    public static function charts(): array {
        $bp = [];
        foreach (self::$provs as $p) {
            $bp[] = ['provinsi'=>$p,'total'=>self::ri(20,280),'beds'=>self::ri(2000,28000),'workforce'=>self::ri(5000,55000),'services'=>self::ri(300,6000)];
        }
        usort($bp, fn($a,$b)=>$b['total']-$a['total']);
        return [
            'by_province' => array_slice($bp,0,15),
            'by_type'     => [['jenis'=>'Rumah Sakit Umum','total'=>1820],['jenis'=>'RS Khusus','total'=>610],['jenis'=>'RS Jiwa','total'=>120],['jenis'=>'RSIA','total'=>230],['jenis'=>'RS Bedah','total'=>93]],
            'by_class'    => [['kelas'=>'A','total'=>72,'beds'=>27847],['kelas'=>'B','total'=>340,'beds'=>95000],['kelas'=>'C','total'=>980,'beds'=>128000],['kelas'=>'D','total'=>1481,'beds'=>62000]],
            'by_ownership'=> [['kepemilikan'=>'Swasta','total'=>1420],['kepemilikan'=>'Pemerintah Daerah','total'=>880],['kepemilikan'=>'Pemerintah Pusat','total'=>260],['kepemilikan'=>'TNI/POLRI','total'=>180],['kepemilikan'=>'BUMN','total'=>133]],
            'by_blu'      => [['status_blu'=>'Non-BLU','total'=>1540],['status_blu'=>'BLU','total'=>820],['status_blu'=>'BLUD','total'=>513]],
        ];
    }

    public static function hospitals(int $page=1, int $perPage=20, array $filters=[], string $sortBy='nama', string $sortDir='ASC'): array {
        $types  = ['Rumah Sakit Umum','RS Khusus','RS Jiwa','RSIA','RS Bedah'];
        $klases = ['A','B','C','D'];
        $blus   = ['BLU','Non-BLU','BLUD'];
        $owns   = ['Pemerintah Pusat','Pemerintah Daerah','Swasta','TNI/POLRI','BUMN'];
        $names  = ['RS Umum Daerah','RS Bhakti Husada','RS Harapan Bunda','RS Awal Bros','RS Siloam','RS Panti Rapih','RS Dr. Soetomo','RS Hasan Sadikin','RS Adam Malik','RS Fatmawati','RS Wahidin Sudirohusodo','RS Kariadi','RS Persahabatan','RS Sardjito','RS Sanglah','RS Pertamina','RS Pelni','RS Medistra','RS Premier','RS Advent'];
        $kab_kotas   = ['Jakarta Pusat','Surabaya','Bandung','Semarang','Medan','Makassar','Tangerang','Yogyakarta','Balikpapan','Denpasar','Palembang','Padang','Pekanbaru','Banda Aceh','Banjarmasin'];

        $all = [];
        for ($i=0;$i<300;$i++) {
            $all[] = [
                'id'=>$i+1,'nama'=>$names[$i%count($names)].' '.($i+1),
                'provinsi'=>self::$provs[$i%count(self::$provs)],
                'kab_kota'=>$kab_kotas[$i%count($kab_kotas)],'alamat'=>'Jl. Kesehatan No.'.($i*3+1),
                'jenis'=>$types[$i%5],'kelas'=>$klases[$i%4],'status_blu'=>$blus[$i%3],
                'kepemilikan'=>$owns[$i%5],
                'total_tempat_tidur'=>self::ri(20,900),'total_layanan'=>self::ri(5,85),'total_tenaga_kerja'=>self::ri(50,1600),
            ];
        }

        // Apply filters
        $filtered = array_filter($all, function($h) use ($filters) {
            if (!empty($filters['provinsi']) && $h['provinsi'] !== $filters['provinsi']) return false;
            if (!empty($filters['kelas'])    && $h['kelas']    !== $filters['kelas'])    return false;
            if (!empty($filters['jenis'])    && $h['jenis']    !== $filters['jenis'])    return false;
            if (!empty($filters['search'])   && stripos($h['nama'].$h['provinsi'].$h['kab_kota'], $filters['search'])===false) return false;
            return true;
        });
        $filtered = array_values($filtered);

        // Sort
        usort($filtered, function($a,$b) use ($sortBy,$sortDir) {
            $va = $a[$sortBy] ?? ''; $vb = $b[$sortBy] ?? '';
            $cmp = is_numeric($va) ? ($va <=> $vb) : strcmp($va,$vb);
            return $sortDir==='DESC' ? -$cmp : $cmp;
        });

        $total = count($filtered);
        $items = array_slice($filtered, ($page-1)*$perPage, $perPage);
        return ['data'=>$items,'total'=>$total,'page'=>$page,'per_page'=>$perPage,'total_pages'=>(int)ceil($total/$perPage)];
    }

    public static function top10(string $metric='beds'): array {
        $all = self::hospitals(1,300)['data'];
        usort($all, function($a,$b) use ($metric) {
            $va = match($metric) {
                'services'  => $a['total_layanan'],
                'workforce' => $a['total_tenaga_kerja'],
                'ratio'     => $a['total_tempat_tidur']>0 ? $a['total_tenaga_kerja']/$a['total_tempat_tidur'] : 0,
                default     => $a['total_tempat_tidur'],
            };
            $vb = match($metric) {
                'services'  => $b['total_layanan'],
                'workforce' => $b['total_tenaga_kerja'],
                'ratio'     => $b['total_tempat_tidur']>0 ? $b['total_tenaga_kerja']/$b['total_tempat_tidur'] : 0,
                default     => $b['total_tempat_tidur'],
            };
            return $vb <=> $va;
        });
        return array_slice($all,0,10);
    }

    public static function mapData(): array {
        $data = [];
        foreach (self::$provs as $p) {
            $coord = self::$coords[$p] ?? null;
            $data[] = [
                'provinsi'       => $p,
                'lat'            => $coord ? $coord[0] : null,
                'lng'            => $coord ? $coord[1] : null,
                'total_hospitals'=> self::ri(18,280),
                'total_beds'     => self::ri(2000,30000),
                'total_workforce'=> self::ri(5000,55000),
                'total_services' => self::ri(300,6000),
                'total_cities'   => self::ri(3,27),
            ];
        }
        return $data;
    }

    public static function insights(): array {
        return [
            'top_province_hospitals'  => ['provinsi'=>'JAWA BARAT','total'=>312],
            'top_province_beds'       => ['provinsi'=>'DKI JAKARTA','total_beds'=>42800],
            'ownership_breakdown'     => [['kepemilikan'=>'Swasta','total'=>1420,'pct'=>49.4],['kepemilikan'=>'Pemerintah Daerah','total'=>880,'pct'=>30.6],['kepemilikan'=>'Pemerintah Pusat','total'=>260,'pct'=>9.0],['kepemilikan'=>'TNI/POLRI','total'=>180,'pct'=>6.3],['kepemilikan'=>'BUMN','total'=>133,'pct'=>4.6]],
            'class_breakdown'         => [['kelas'=>'D','total'=>1481,'beds'=>62000],['kelas'=>'C','total'=>980,'beds'=>128000],['kelas'=>'B','total'=>340,'beds'=>95000],['kelas'=>'A','total'=>72,'beds'=>27847]],
            'underserved_provinces'   => [['provinsi'=>'KALIMANTAN UTARA','total'=>18],['provinsi'=>'GORONTALO','total'=>22],['provinsi'=>'SULAWESI BARAT','total'=>25]],
            'high_capacity_provinces' => [['provinsi'=>'DKI JAKARTA','avg_beds'=>238.4,'hospitals'=>180],['provinsi'=>'DI YOGYAKARTA','avg_beds'=>184.2,'hospitals'=>88]],
            'workforce_ratio'         => [['provinsi'=>'DKI JAKARTA','ratio'=>4.82],['provinsi'=>'DI YOGYAKARTA','ratio'=>4.21]],
            'blu_distribution'        => [['status_blu'=>'Non-BLU','total'=>1540,'pct'=>53.6],['status_blu'=>'BLU','total'=>820,'pct'=>28.5],['status_blu'=>'BLUD','total'=>513,'pct'=>17.9]],
        ];
    }

    public static function filterOptions(): array {
        return [
            'provinces'    => self::$provs,
            'cities'       => ['Jakarta Pusat','Surabaya','Bandung','Semarang','Medan','Makassar','Tangerang','Yogyakarta','Balikpapan','Denpasar'],
            'classes'      => ['A','B','C','D'],
            'types'        => ['Rumah Sakit Umum','RS Khusus','RS Jiwa','RSIA','RS Bedah'],
            'ownerships'   => ['Pemerintah Pusat','Pemerintah Daerah','Swasta','TNI/POLRI','BUMN'],
            'blu_statuses' => ['BLU','Non-BLU','BLUD'],
        ];
    }
}