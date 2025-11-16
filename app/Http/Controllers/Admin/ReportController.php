<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Report;
use App\Models\Komentar;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    public function list(Request $request)
    {
        $query = Report::with(['komentar', 'reportable', 'reporter']);
        
        // Filter by type (content or comment)
        if ($request->filled('type')) {
            if ($request->type === 'content') {
                $query->whereNotNull('reportable_type');
            } elseif ($request->type === 'comment') {
                $query->whereNotNull('comment_id');
            }
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $reports = $query->orderBy('created_at','desc')->limit(200)->get()->map(function($r){
            $data = [
                'id' => $r->id,
                'type' => $r->comment_id ? 'comment' : 'content',
                'reason' => $r->reason,
                'reporter' => $r->reporter ? $r->reporter->nama : 'Anonymous',
                'status' => $r->status,
                'created_at' => optional($r->created_at)->format('d/m/Y H:i'),
            ];
            
            if ($r->comment_id) {
                // Comment report
                $data['comment_preview'] = str($r->komentar->isi ?? 'Komentar dihapus')->limit(80);
                $data['comment_id'] = $r->comment_id;
            } else {
                // Content report
                $data['content_type'] = class_basename($r->reportable_type);
                $data['content_id'] = $r->reportable_id;
                
                if ($r->reportable) {
                    if ($r->reportable_type === 'App\Models\Foto') {
                        $data['content_preview'] = $r->reportable->judul ?? 'Foto #' . $r->reportable_id;
                    } elseif ($r->reportable_type === 'App\Models\Gallery') {
                        $data['content_preview'] = $r->reportable->nama ?? 'Gallery #' . $r->reportable_id;
                    } else {
                        $data['content_preview'] = 'Konten #' . $r->reportable_id;
                    }
                } else {
                    $data['content_preview'] = 'Konten dihapus';
                }
            }
            
            return $data;
        });
        
        return response()->json(['data'=>$reports]);
    }

    public function resolve($id)
    {
        $r = Report::findOrFail($id);
        $r->update(['status'=>'resolved']);
        return response()->json(['success'=>true]);
    }

    public function reject($id)
    {
        $r = Report::findOrFail($id);
        $r->update(['status'=>'rejected']);
        return response()->json(['success'=>true]);
    }
}
