public function index()
{
    $model = new \App\Models\BarangModel();
    $data['barang'] = $model->findAll();
    return view('barang/index', $data);
}