<?php
// app/Controllers/ApiController.php

class ApiController {

    private HospitalModel $model;

    public function __construct() {
        $this->model = new HospitalModel();
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');
        if ($_SERVER['REQUEST_METHOD']==='OPTIONS') { http_response_code(200); exit; }
    }

    private function json(array $data, int $code=200): void {
        http_response_code($code);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function kpi(): void {
        $f = QueryHelper::filters();
        $this->json(['success'=>true,'data'=>$this->model->getKPI($f),'db'=>$this->model->isConnected()]);
    }

    public function charts(): void {
        $f = QueryHelper::filters();
        $this->json(['success'=>true,'data'=>$this->model->getCharts($f)]);
    }

    public function hospitals(): void {
        $f       = QueryHelper::filters();
        $page    = max(1,(int)($_GET['page']??1));
        $perPage = (int)($_GET['per_page']??PER_PAGE_DEFAULT);
        if (!in_array($perPage, PER_PAGE_OPTIONS)) $perPage = PER_PAGE_DEFAULT;
        $sortBy  = $_GET['sort_by']??'nama';
        $sortDir = $_GET['sort_dir']??'ASC';
        $result  = $this->model->getHospitals($f,$page,$perPage,$sortBy,$sortDir);
        $this->json(['success'=>true,'data'=>$result['data'],'pagination'=>['total'=>$result['total'],'page'=>$result['page'],'per_page'=>$result['per_page'],'total_pages'=>$result['total_pages']]]);
    }

    public function top10(): void {
        $f      = QueryHelper::filters();
        $metric = in_array($_GET['metric']??'',['beds','services','workforce','ratio'])?$_GET['metric']:'beds';
        $this->json(['success'=>true,'data'=>$this->model->getTop10($f,$metric),'metric'=>$metric]);
    }

    public function map(): void {
        $this->json(['success'=>true,'data'=>$this->model->getMapData()]);
    }

    public function insights(): void {
        $this->json(['success'=>true,'data'=>$this->model->getInsights()]);
    }

    public function filters(): void {
        $this->json(['success'=>true,'data'=>$this->model->getFilterOptions()]);
    }

    public function comparison(): void {
        $type  = in_array($_GET['type']??'',['province','class','ownership'])?$_GET['type']:'province';
        $items = array_filter(array_map('trim',explode(',',($_GET['items']??''))));
        if (empty($items)) { $this->json(['success'=>false,'error'=>'No items'],400); }
        $this->json(['success'=>true,'data'=>$this->model->getComparison($type,$items),'type'=>$type]);
    }

    public function hospitalDetail(): void {
        $id = (int)($_GET['id']??0);
        if (!$id) { $this->json(['success'=>false,'error'=>'Invalid ID'],400); }
        // If mock, return from mock list
        $result = $this->model->getHospitals([],1,300);
        $h = array_filter($result['data'],fn($x)=>$x['id']===$id);
        $h = array_values($h);
        if (empty($h)) { $this->json(['success'=>false,'error'=>'Not found'],404); }
        $this->json(['success'=>true,'data'=>$h[0]]);
    }
}