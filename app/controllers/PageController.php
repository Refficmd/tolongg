<?php
// app/Controllers/PageController.php

class PageController {

    private HospitalModel $model;
    private array $filterOpts;
    private array $kpi;
    private bool  $dbOk;

    public function __construct() {
        $this->model      = new HospitalModel();
        $this->filterOpts = $this->model->getFilterOptions();
        $this->kpi        = $this->model->getKPI();
        $this->dbOk       = $this->model->isConnected();
    }

    private function render(string $view, array $data=[]): void {
        extract(array_merge([
            'filterOpts' => $this->filterOpts,
            'kpi'        => $this->kpi,
            'dbOk'       => $this->dbOk,
            'pageKey'    => $view,
        ], $data));
        require __DIR__.'/../Views/layouts/main.php';
    }

    // ── Pages ──
    public function dashboard():  void { $this->render('dashboard'); }
    public function analytics():  void { $this->render('analytics'); }
    public function top():        void { $this->render('top'); }
    public function regional():   void { $this->render('regional'); }
    public function insights():   void { $this->render('insights'); }
    public function comparison():void { $this->render('comparison'); }
    public function reports():    void { $this->render('reports'); }
    public function settings():   void { $this->render('settings'); }

    public function hospitals(): void {
        $filters = QueryHelper::filters();
        $page    = max(1,(int)($_GET['page']??1));
        $perPage = (int)($_GET['per_page']??PER_PAGE_DEFAULT);
        if (!in_array($perPage,PER_PAGE_OPTIONS)) $perPage=PER_PAGE_DEFAULT;
        $sortBy  = $_GET['sort_by']??'nama';
        $sortDir = $_GET['sort_dir']??'ASC';
        $result  = $this->model->getHospitals($filters,$page,$perPage,$sortBy,$sortDir);
        $this->render('hospitals', [
            'hospitals'  => $result['data'],
            'pagination' => ['total'=>$result['total'],'page'=>$result['page'],'per_page'=>$result['per_page'],'total_pages'=>$result['total_pages']],
            'filters'    => $filters,
            'sortBy'     => $sortBy,
            'sortDir'    => $sortDir,
        ]);
    }
}