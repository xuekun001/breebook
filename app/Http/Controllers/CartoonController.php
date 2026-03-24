<?php

namespace App\Http\Controllers;

use App\Models\Cartoon;
use App\Models\CartoonRecommend;
use Illuminate\Support\Facades\DB;

class CartoonController extends Controller
{
    public function index()
    {
        //腐漫首页

        $data = cache()->rememberForEver('fuman_index', function () {

            //用户推荐
            $recommend_ids = CartoonRecommend::where('name', 'recommend')->orderbyDesc('rank')->take(24)->pluck('cartoon_id')->toArray();
            $count         = count($recommend_ids);
            if ($count == 0) {
                $data['recommend'] = Cartoon::latest('id')->skip(200)->take(24)->get();
            } else if ($count > 0 && $count < 24) {
                $order_ids         = implode(',', $recommend_ids);
                $recommends        = Cartoon::whereIn('id', $recommend_ids)->orderByRaw(DB::raw("FIELD(id, $order_ids)"))->get();
                $rand              = Cartoon::latest('id')->skip(200)->take(24 - count($recommends))->get();
                $data['recommend'] = $recommends->merge($rand);
            } else {
                $order_ids         = implode(',', $recommend_ids);
                $data['recommend'] = Cartoon::whereIn('id', $recommend_ids)->orderByRaw(DB::raw("FIELD(id, $order_ids)"))->get();
            }

            //连载中
            $continue_ids = CartoonRecommend::where('name', 'continue')->orderbyDesc('rank')->take(24)->pluck('cartoon_id')->toArray();
            $count        = count($continue_ids);
            if ($count == 0) {
                $data['continue'] = Cartoon::latest('id')->skip(100)->take(24)->get();
            } else if ($count > 0 && $count < 24) {
                $order_ids        = implode(',', $continue_ids);
                $continues        = Cartoon::whereIn('id', $continue_ids)->orderByRaw(DB::raw("FIELD(id, $order_ids)"))->get();
                $rand             = Cartoon::latest('id')->skip(100)->take(24 - count($continues))->get();
                $data['continue'] = $continues->merge($rand);
            } else {
                $order_ids        = implode(',', $continue_ids);
                $data['continue'] = Cartoon::whereIn('id', $continue_ids)->orderByRaw(DB::raw("FIELD(id, $order_ids)"))->get();
            }

            //最近更新
            $update_ids = CartoonRecommend::where('name', 'update')->orderbyDesc('rank')->take(24)->pluck('cartoon_id')->toArray();
            $count      = $count      = count($update_ids);
            if ($count == 0) {
                $data['update'] = Cartoon::latest('id')->take(24)->get();
            } else if ($count > 0 && $count < 24) {
                $order_ids      = implode(',', $update_ids);
                $updates        = Cartoon::whereIn('id', $update_ids)->orderByRaw(DB::raw("FIELD(id, $order_ids)"))->get();
                $rand           = Cartoon::latest('id')->take(24 - count($updates))->get();
                $data['update'] = $updates->merge($rand);
            } else {
                $order_ids      = implode(',', $update_ids);
                $data['update'] = Cartoon::whereIn('id', $update_ids)->orderByRaw(DB::raw("FIELD(id, $order_ids)"))->get();

            }

            //热门
            $hot_ids = CartoonRecommend::where('name', 'hot')->orderbyDesc('rank')->take(24)->pluck('cartoon_id')->toArray();
            $count   = count($hot_ids);
            if ($count == 0) {
                $data['hot'] = Cartoon::oldest('id')->take(8)->get();
            } else if ($count > 0 && $count < 8) {
                $order_ids   = implode(',', $hot_ids);
                $hots        = Cartoon::whereIn('id', $hot_ids)->orderByRaw(DB::raw("FIELD(id, $order_ids)"))->get();
                $rand        = Cartoon::oldest('id')->take(8 - count($hots))->get();
                $data['hot'] = $hots->merge($rand);
            } else {
                $order_ids   = implode(',', $hot_ids);
                $data['hot'] = Cartoon::whereIn('id', $hot_ids)->orderByRaw(DB::raw("FIELD(id, $order_ids)"))->get();
            }

            return $data;
        });

        return view('cartoon.index')->with('data', $data);
    }

    public function all()
    {
        //FIXME: 修复真实的 连载，地区，热门，更新，最新
        $type = request('type');
        $page = request('page', 1);
        $data = cache()->rememberForEver("type_" . $type . "_page_" . $page, function () use ($type) {
            $cartoons     = Cartoon::where('type', '!=', '待分类')->pluck('type', 'id')->toArray();
            $typeTj       = [];
            $cartoon_type = [];
            foreach ($cartoons as $id => $key) {
                $key     = str_replace('｜', ',', $key);
                $key     = str_replace('/', ',', $key);
                $typeArr = explode(',', $key);
                foreach ($typeArr as $key_) {
                    if (array_key_exists($key_, $typeTj)) {
                        $typeTj[$key_] = $typeTj[$key_] + 1;
                    } else {
                        $typeTj[$key_] = 1;
                    }
                    $cartoon_type[$key_][] = $id;
                }
            }
            $typeTj['待分类'] = Cartoon::where('type', '待分类')->count();
            arsort($typeTj);
            if (count($typeTj) <= 100) {
                $length = count($typeTj);
            } else {
                $length = count($typeTj) - 100;
            }
            array_splice($typeTj, -$length);
            $data['types'] = $typeTj;

            if ($type == '待分类') {
                $data['all'] = Cartoon::where('type', '待分类')->latest('rank')->paginate(24);
                return view('cartoon.all')->with('data', $data);
            }

            if ($type) {
                $data['all'] = Cartoon::whereIn('id', $cartoon_type[$type])->latest('rank')->paginate(24);
            } else {
                $data['all'] = Cartoon::latest('rank')->paginate(24);
            }
            return $data;

        });

        return view('cartoon.all')->with('data', $data);
    }

    public function rank()
    {
        $data['rank'] = Cartoon::latest('id')->paginate(24);
        return view('cartoon.rank')->with('data', $data);
    }

    public function search()
    {
        $kw              = get_kw();
        $data['results'] = Cartoon::search($kw)->paginate(24);
        return view('cartoon.search')->with('data', $data);
    }

    public function show($id)
    {
        $cartoon = Cartoon::findOrFail($id);
        $guess   = Cartoon::latest('id')->take(12)->get();
        return view('cartoon.show')
            ->with('cartoon', $cartoon)
            ->with('guess', $guess);
    }

    public function chapter($id, $chapter)
    {
        $cartoon = Cartoon::findOrFail($id);
        //第X话从1开始
        if ($chapter <= 0) {
            $chapter = 1;
        }
        return view('cartoon.chapter')->with('cartoon', $cartoon)->with('chapter', $chapter);
    }
}
