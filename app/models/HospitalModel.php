<?php
// app/Models/HospitalModel.php

class HospitalModel {

    private ?PDO $db;

    public function __construct() {
        $this->db = getDB();
    }

    public function isConnected(): bool { return $this->db !== null; }

    public function getKPI(array $filters = []): array {
        if (!$this->db) return MockData::kpi();
        ['where'=>$w,'params'=>$p] = QueryHelper::buildWhere($filters);
        return [
            'total_hospitals' => (int)QueryHelper::scalar($this->db,"SELECT COUNT(*) FROM hospitals $w",$p),
            'total_provinces' => (int)QueryHelper::scalar($this->db,"SELECT COUNT(DISTINCT provinsi) FROM hospitals $w",$p),
            'total_beds'      => (int)QueryHelper::scalar($this->db,"SELECT COALESCE(SUM(total_tempat_tidur),0) FROM hospitals $w",$p),
            'total_services'  => (int)QueryHelper::scalar($this->db,"SELECT COALESCE(SUM(total_layanan),0) FROM hospitals $w",$p),
            'total_workforce' => (int)QueryHelper::scalar($this->db,"SELECT COALESCE(SUM(total_tenaga_kerja),0) FROM hospitals $w",$p),
        ];
    }

    public function getCharts(array $filters = []): array {
        if (!$this->db) return MockData::charts();
        ['where'=>$w,'params'=>$p] = QueryHelper::buildWhere($filters);
        return [
            'by_province' => QueryHelper::all($this->db,"SELECT provinsi,COUNT(*) total,SUM(total_tempat_tidur) beds,SUM(total_tenaga_kerja) workforce,SUM(total_layanan) services FROM hospitals $w GROUP BY provinsi ORDER BY total DESC LIMIT 15",$p),
            'by_type'     => QueryHelper::all($this->db,"SELECT jenis,COUNT(*) total FROM hospitals $w GROUP BY jenis ORDER BY total DESC",$p),
            'by_class'    => QueryHelper::all($this->db,"SELECT kelas,COUNT(*) total,SUM(total_tempat_tidur) beds FROM hospitals $w GROUP BY kelas ORDER BY total DESC",$p),
            'by_ownership'=> QueryHelper::all($this->db,"SELECT kepemilikan,COUNT(*) total FROM hospitals $w GROUP BY kepemilikan ORDER BY total DESC",$p),
            'by_blu'      => QueryHelper::all($this->db,"SELECT status_blu,COUNT(*) total FROM hospitals $w GROUP BY status_blu ORDER BY total DESC",$p),
        ];
    }

    public function getHospitals(array $filters=[], int $page=1, int $perPage=20, string $sortBy='nama', string $sortDir='ASC'): array {
        if (!$this->db) return MockData::hospitals($page,$perPage,$filters,$sortBy,$sortDir);

        $allowed = ['nama','provinsi','kab_kota','kelas','total_tempat_tidur','total_layanan','total_tenaga_kerja'];
        if (!in_array($sortBy,$allowed)) $sortBy='nama';
        $sortDir = strtoupper($sortDir)==='DESC'?'DESC':'ASC';

        ['where'=>$w,'params'=>$p] = QueryHelper::buildWhere($filters);
        $total  = (int)QueryHelper::scalar($this->db,"SELECT COUNT(*) FROM hospitals $w",$p);
        $offset = ($page-1)*$perPage;

        $stmt = $this->db->prepare("SELECT id,nama,provinsi,kab_kota,jenis,kelas,status_blu,kepemilikan,total_tempat_tidur,total_layanan,total_tenaga_kerja,alamat FROM hospitals $w ORDER BY $sortBy $sortDir LIMIT :lim OFFSET :off");
        foreach ($p as $k=>$v) $stmt->bindValue($k,$v);
        $stmt->bindValue(':lim',$perPage,PDO::PARAM_INT);
        $stmt->bindValue(':off',$offset,PDO::PARAM_INT);
        $stmt->execute();

        return ['data'=>$stmt->fetchAll(),'total'=>$total,'page'=>$page,'per_page'=>$perPage,'total_pages'=>(int)ceil($total/$perPage)];
    }

    public function getTop10(array $filters=[], string $metric='beds'): array {
        if (!$this->db) return MockData::top10($metric);
        ['where'=>$w,'params'=>$p] = QueryHelper::buildWhere($filters);
        $order = match($metric) {
            'services'  => 'total_layanan DESC',
            'workforce' => 'total_tenaga_kerja DESC',
            'ratio'     => 'ROUND(total_tenaga_kerja/NULLIF(total_tempat_tidur,0),2) DESC',
            default     => 'total_tempat_tidur DESC',
        };
        return QueryHelper::all($this->db,"SELECT id,nama,provinsi,kab_kota,kelas,kepemilikan,total_tempat_tidur,total_layanan,total_tenaga_kerja,ROUND(total_tenaga_kerja/NULLIF(total_tempat_tidur,0),2) workforce_ratio FROM hospitals $w ORDER BY $order LIMIT 10",$p);
    }

    public function getMapData(): array {
        if (!$this->db) return MockData::mapData();
        $coords = [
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
        $rows = QueryHelper::all($this->db,"SELECT provinsi,COUNT(*) total_hospitals,SUM(total_tempat_tidur) total_beds,SUM(total_layanan) total_services,SUM(total_tenaga_kerja) total_workforce,ROUND(AVG(total_tempat_tidur),1) avg_beds,COUNT(DISTINCT kab_kota) total_cities FROM hospitals GROUP BY provinsi ORDER BY total_hospitals DESC");
        foreach ($rows as &$row) {
            $k = strtoupper(trim($row['provinsi']));
            $row['lat'] = $coords[$k][0] ?? null;
            $row['lng'] = $coords[$k][1] ?? null;
        }
        return $rows;
    }

    public function getInsights(): array {
        if (!$this->db) return MockData::insights();
        $db = $this->db;
        return [
            'top_province_hospitals'  => QueryHelper::one($db,"SELECT provinsi,COUNT(*) total FROM hospitals GROUP BY provinsi ORDER BY total DESC LIMIT 1"),
            'top_province_beds'       => QueryHelper::one($db,"SELECT provinsi,SUM(total_tempat_tidur) total_beds FROM hospitals GROUP BY provinsi ORDER BY total_beds DESC LIMIT 1"),
            'ownership_breakdown'     => QueryHelper::all($db,"SELECT kepemilikan,COUNT(*) total,ROUND(COUNT(*)*100.0/(SELECT COUNT(*) FROM hospitals),1) pct FROM hospitals GROUP BY kepemilikan ORDER BY total DESC"),
            'class_breakdown'         => QueryHelper::all($db,"SELECT kelas,COUNT(*) total,SUM(total_tempat_tidur) beds FROM hospitals GROUP BY kelas ORDER BY total DESC"),
            'underserved_provinces'   => QueryHelper::all($db,"SELECT provinsi,COUNT(*) total FROM hospitals GROUP BY provinsi ORDER BY total ASC LIMIT 5"),
            'high_capacity_provinces' => QueryHelper::all($db,"SELECT provinsi,ROUND(AVG(total_tempat_tidur),1) avg_beds,COUNT(*) hospitals FROM hospitals GROUP BY provinsi HAVING hospitals>=2 ORDER BY avg_beds DESC LIMIT 5"),
            'workforce_ratio'         => QueryHelper::all($db,"SELECT provinsi,ROUND(SUM(total_tenaga_kerja)/NULLIF(SUM(total_tempat_tidur),0),2) ratio FROM hospitals GROUP BY provinsi ORDER BY ratio DESC LIMIT 5"),
            'blu_distribution'        => QueryHelper::all($db,"SELECT status_blu,COUNT(*) total,ROUND(COUNT(*)*100.0/(SELECT COUNT(*) FROM hospitals),1) pct FROM hospitals GROUP BY status_blu"),
        ];
    }

    public function getFilterOptions(): array {
        if (!$this->db) return MockData::filterOptions();
        return [
            'provinces'    => QueryHelper::column($this->db,"SELECT DISTINCT provinsi FROM hospitals WHERE provinsi IS NOT NULL ORDER BY provinsi"),
            'cities'       => QueryHelper::column($this->db,"SELECT DISTINCT kab_kota FROM hospitals WHERE kab_kota IS NOT NULL ORDER BY kab_kota"),
            'classes'      => QueryHelper::column($this->db,"SELECT DISTINCT kelas FROM hospitals WHERE kelas IS NOT NULL ORDER BY kelas"),
            'types'        => QueryHelper::column($this->db,"SELECT DISTINCT jenis FROM hospitals WHERE jenis IS NOT NULL ORDER BY jenis"),
            'ownerships'   => QueryHelper::column($this->db,"SELECT DISTINCT kepemilikan FROM hospitals WHERE kepemilikan IS NOT NULL ORDER BY kepemilikan"),
            'blu_statuses' => QueryHelper::column($this->db,"SELECT DISTINCT status_blu FROM hospitals WHERE status_blu IS NOT NULL ORDER BY status_blu"),
        ];
    }

    public function getComparison(string $type, array $items): array {
        if (!$this->db) {
            return array_map(fn($v)=>['label'=>$v,'hospitals'=>rand(20,312),'beds'=>rand(2000,42000),'services'=>rand(200,5000),'workforce'=>rand(5000,50000),'avg_beds'=>round(rand(80,300)/10,1),'workforce_ratio'=>round(rand(15,60)/10,2)], $items);
        }
        if (empty($items)) return [];
        $field = match($type) { 'class'=>'kelas', 'ownership'=>'kepemilikan', default=>'provinsi' };
        $ph    = implode(',',array_fill(0,count($items),'?'));
        $stmt  = $this->db->prepare("SELECT $field label,COUNT(*) hospitals,SUM(total_tempat_tidur) beds,SUM(total_layanan) services,SUM(total_tenaga_kerja) workforce,ROUND(AVG(total_tempat_tidur),1) avg_beds,ROUND(SUM(total_tenaga_kerja)/NULLIF(SUM(total_tempat_tidur),0),2) workforce_ratio FROM hospitals WHERE $field IN($ph) GROUP BY $field");
        $stmt->execute(array_values($items));
        return $stmt->fetchAll();
    }

    public function getTotalCount(): int {
        if (!$this->db) return 2873;
        return (int)QueryHelper::scalar($this->db,"SELECT COUNT(*) FROM hospitals");
    }
}