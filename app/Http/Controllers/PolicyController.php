<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Policy;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class PolicyController extends Controller
{
    public function show($slug)
    {
        $policy = Policy::where('slug', $slug)->firstOrFail();
        $pages = Page::orderBy('id_priority', 'asc')->orderBy('id', 'asc')->get();
        $projects = Project::where('link', '!=', null)->get();
        // Bản đang ẩn: khách thấy "đang cập nhật", admin xem trước được
        $isAdmin = auth()->check() && Gate::allows(config('constants.USER_PERMISSION'));

        // Link xem trước trong backend: ?lang=vn|en chỉ áp dụng cho lần tải này, không đổi ngôn ngữ đang chọn
        if ($isAdmin && in_array(request('lang'), ['vn', 'en'], true)) {
            app()->setLocale(request('lang'));
        }

        return view('page.policy',compact('policy', 'pages', 'projects', 'isAdmin'));
    }

    public function index()
    {
        abort_unless(Gate::allows(config('constants.USER_PERMISSION')), 403);

        return Inertia::render('Policy/Index', ['policies' => Policy::orderBy('id_priority')->get()]);
    }

    public function update(Request $request, $id)
    {
        abort_unless(Gate::allows(config('constants.USER_PERMISSION')), 403);

        $data = $request->validate([
            'title_vn' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'content_vn' => 'required|string',
            'content_en' => 'nullable|string',
            'id_priority' => 'required|integer|min:0',
            'is_published' => 'required|boolean',
        ]);

        Policy::findOrFail($id)->update($data);

        return back();
    }
}
