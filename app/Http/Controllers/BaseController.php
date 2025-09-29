<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BaseController extends Controller
{
    protected $repository;
    protected $modelName;
    protected $viewPath;
    protected $rules = [];

    public function __construct($repository, $modelName, $viewPath)
    {
        $this->repository = $repository;
        $this->modelName = $modelName;
        $this->viewPath = $viewPath;
    }

    public function index()
    {
        $records = $this->repository->all();
        $title = "<h1 class='text-center'> {$this->modelName} Listing </h1>";

        return view("{$this->viewPath}.index", compact('records', 'title'));
    }

    public function create()
    {
        $title = "<h1 class='text-center'> Create {$this->modelName} </h1>";
        return view("{$this->viewPath}.create", compact('title'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules);
        $this->repository->create($data);
        return redirect()->route("{$this->viewPath}.index");
    }

    public function show($id)
    {
        $record = $this->repository->find($id);
        $title = "<h1 class='text-center'> {$this->modelName} Details </h1>";
        return view("{$this->viewPath}.show", compact('record', 'title'));
    }

    public function edit($id)
    {
        $record = $this->repository->find($id);
        $title = "<h1 class='text-center'> Edit {$this->modelName} </h1>";
        return view("{$this->viewPath}.edit", compact('record', 'title'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate($this->rules);
        $this->repository->update($id, $data);
        return redirect()->route("{$this->viewPath}.index");
    }

    public function delete($id)
    {
        $this->repository->delete($id);
        return redirect()->back();
    }
}
