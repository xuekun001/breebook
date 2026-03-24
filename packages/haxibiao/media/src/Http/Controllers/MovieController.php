<?php

namespace Haxibiao\Media\Http\Controllers;

use App\Favorite;
use App\Like;
use App\Movie;
use App\MovieHistory;
use App\Task;
use App\User;
use Haxibiao\Media\Http\Controller;
use Haxibiao\Media\SearchLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class MovieController extends Controller
{
    // movie/list/{分类}-{年代}-{类型}-{地区}-{语言}-{排序}----
    // 预留三个参数
    function list($pattern) {
        $parameters = explode('-', $pattern);

        $categoryId = data_get($parameters, '0'); // region
        $year       = data_get($parameters, '1'); // year
        $type       = data_get($parameters, '2'); // type_name
        $area       = data_get($parameters, '3'); // country
        $language   = data_get($parameters, '4'); // lang
        $order      = data_get($parameters, '5', 'latest'); // order

        $category = data_get(Movie::whereNotNull('cover')->getCategories(), $categoryId);

        //原来 这里是status!=-1显示数据，还有一些项目因为历史原因status=-2，-6...
        //这里换成publish会导致一些web首页movie数据出不来，注意去修改movie数据status为1
        $query = \App\Movie::whereNotNull('cover')
            ->when($category, function ($q) use ($category) {
                return $q->where('region', $category);
            })->when($year, function ($q) use ($year) {
            $years = explode('_', $year);
            if (count($years) > 2) {
                return $q->whereBetWeen('year', [data_get($years, '1'), data_get($years, '0')]);
            }
            return $q->where('year', $year);
        })->when($type, function ($q) use ($type) {
            return $q->where('type_name', $type);
        })->when($area, function ($q) use ($area) {
            return $q->where('country', $area);
        })->when($language, function ($q) use ($language) {
            return $q->where('lang', $language);
        });
        $query  = $query->orderBy('id', 'desc');
        $movies = $query->paginate(40);
        return view('movie.type')->with('movies', $movies);
    }

    public function search()
    {
        $query = get_kw();
        if (config('media.meilisearch.enable', false)) {
            $result = Movie::search($query)->paginate(10);
        } else {
            $result = Movie::whereNotNull('cover')->orderBy('id')->where('name', 'like', '%' . $query . '%')->paginate(10);
            //scout搜索自动已append query=
            $result->appends(['query' => $query]);
        }

        $hot       = Movie::whereNotNull('cover')->orderBy('id')->paginate(10);
        $recommend = Movie::whereNotNull('cover')->where('rank', 30)->take(4)->inRandomOrder()->get();
        SearchLog::saveSearchLog($query);
        return view('movie.search', [
            'hot'       => $hot,
            'result'    => $result,
            'recommend' => $recommend,
            'kw'        => $query,
        ]);
    }

    /**
     * 影视分类页面
     */
    public function types()
    {
        $types = movie_types();
        return view('movie.types', compact('types'));
    }

    /**
     * 首页数据的全部逻辑
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        if (is_enable_pwa()) {
            return pwa_view();
        }

        $qb = Movie::whereNotNull('cover');
        // 首页默认不展示内涵片,支持env配置
        $qb->where('is_neihan', env('IS_NEIHAN', false));

        $cacheTTL = 10 * 60; // 缓存10分钟

        //热门电影
        $hotMovies = (clone $qb)->take(15)->get();

        //热门分类
        $categoryMovies = Cache::remember('movie-index-category-movies', $cacheTTL, function () use ($qb) {
            return [
                '美剧' => [
                    (clone $qb)->where('region', '美剧')->latest('id')->take(6)->get(),
                    (clone $qb)->where('region', '美剧')->latest('id')->offset(6)->take(12)->get(),
                    'meiju',
                ],
                '日剧' => [
                    (clone $qb)->where('region', '日剧')->latest('id')->take(6)->get(),
                    (clone $qb)->where('region', '日剧')->latest('id')->offset(6)->take(12)->get(),
                    'riju',
                ],
                '韩剧' => [
                    (clone $qb)->where('region', '韩剧')->latest('id')->take(6)->get(),
                    (clone $qb)->where('region', '韩剧')->latest('id')->offset(6)->take(12)->get(),
                    'hanju',
                ],
                '港剧' => [
                    (clone $qb)->where('region', '港剧')->latest('id')->take(6)->get(),
                    (clone $qb)->where('region', '港剧')->latest('id')->offset(6)->take(12)->get(),
                    'gangju',
                ],
            ];
        });

        //排行榜
        $cate_ranks = Cache::remember('movie-index-category-ranks', $cacheTTL, function () use ($qb) {
            return [
                '美剧' => [
                    'cate'   => 'meiju',
                    'movies' => (clone $qb)->where('region', '美剧')->latest('id')->offset(18)->take(8)->get(),
                ],
                '日剧' => [
                    'cate'   => 'riju',
                    'movies' => (clone $qb)->where('region', '日剧')->latest('id')->offset(18)->take(8)->get(),
                ],
                '韩剧' => [
                    'cate'   => 'hanju',
                    'movies' => (clone $qb)->where('region', '韩剧')->latest('id')->offset(18)->take(8)->get(),
                ],
                '港剧' => [
                    'cate'   => 'gangju',
                    'movies' => (clone $qb)->where('region', '港剧')->latest('id')->offset(18)->take(8)->get(),
                ],
            ];
        });

        return view('movie.index', [
            'hotMovies'      => $hotMovies,
            'categoryMovies' => $categoryMovies,
            'cate_ranks'     => $cate_ranks,
        ]);
    }

    public function login(Request $request)
    {
        $phone = $request->get('phone');
        $pwd   = $request->get('pwd');
        $name  = $request->get('name', '匿名用户');
        $user  = User::where('phone', $phone)->first();
        if ($user) {
            if (password_verify($pwd, $user->password) == false) {
                return returnData(null, '账号或密码不对', 403);
            }
        } else {
            // 首次登陆即注册
            $user = User::CreateUser($name, $phone, $pwd);
        }
        \Auth::login($user, true);
        return returnData($user->toArray(), '登录成功', 200);
    }

    public function task()
    {
        //避开任务列表refetch重复matomo事件
        $type  = $args['type'] ?? 'All';
        $tasks = [];

        $user = getUser(false);
        if ($user) {
            //单次查询一个分类的
            $assignments = Task::getAssignments($user, $type);
            foreach ($assignments as $assignment) {
                $task = $assignment->task;
                //指派的 属性alias 过去给gql用
                $task->assignment = $assignment;
                $task->user       = $assignment->user;
                $tasks[]          = $task;
            }
        } else {
            Task::enabled()->when($type != 'All', function ($query) use ($type) {
                return $query->where('type', $type);
            })->get()->each(function ($noStatusTask) use (&$tasks) {
                $tasks[] = $noStatusTask;
            });
        }

        $tasks = collect($tasks)->sortByDesc('rank')->all();
        return view('movie.task')->with('tasks', $tasks)->with('cate', "任务");
    }

    public function show($movieId)
    {
        if (is_enable_pwa()) {
            return pwa_view();
        }

        $movie = \App\Movie::find($movieId);
        if (blank($movie)) {
            abort(404);
        }

        //FIXME: 用sns 实现是否已收藏...
        $movie->favorited = false;

        //同导演作品
        $recommend = $movie->relatedMoviesQuery()->take(6)->get()->shuffle();
        //同地区作品
        $more = $movie->regionMoviesQuery()->skip(rand(0, 500))->take(6)->get();

        // FIXME: 保存观看历史功能留到前端缓存开发记录

        return view('movie.show')
            ->with('movie', $movie)
            ->with('recommend', $recommend)
            ->with('more', $more);
    }

    public function favorites()
    {
        $user = getUser();
        $type = request()->get('type');

        if ($type == 'like') {
            $movieID = Like::where([
                'user_id'      => $user->id,
                'likable_type' => 'movies',
            ])->select('likable_id')->get()->pluck('likable_id');
            $cate = "喜欢";
        } else if ($type == 'favorite') {
            $movieID = Favorite::where([
                'user_id'        => $user->id,
                'favorable_type' => 'movies',
            ])->select('favorable_id')->get()->pluck('favorable_id');
            $cate = "收藏";
        } else if ($type == 'history') {
            $movieID = MovieHistory::where([
                'user_id' => $user->id,
            ])->select('movie_id')->get()->pluck('movie_id');
            $cate = "足迹";
        }

        $movies = Movie::whereNotNull('cover')
            ->withoutGlobalScopes()
            ->whereIn('id', $movieID)
            ->paginate(18);
        return view('movie.favorites', [
            'cate'   => $cate,
            'movies' => $movies,
        ]);
    }

    public function riju()
    {
        $qb     = Movie::whereNotNull('cover')->where('region', "日剧");
        $qb     = movie_query_filtered($qb);
        $movies = (clone $qb)->paginate(24)->withQueryString();
        return view('movie.type')
            ->with('movies', $movies)
            ->with('cate', "日剧")
            ->with('cate_id', 1);
    }

    public function meiju()
    {
        $qb     = Movie::whereNotNull('cover')->where('region', "美剧");
        $qb     = movie_query_filtered($qb);
        $movies = (clone $qb)->paginate(24)->withQueryString();
        return view('movie.type')
            ->with('movies', $movies)
            ->with('cate', "美剧")
            ->with('cate_id', 2);
    }

    public function hanju()
    {
        $qb     = Movie::whereNotNull('cover')->where('region', "韩剧");
        $qb     = movie_query_filtered($qb);
        $movies = (clone $qb)->paginate(24)->withQueryString();
        return view('movie.type')
            ->with('movies', $movies)
            ->with('cate', "韩剧")
            ->with('cate_id', 3);
    }

    public function gangju()
    {
        $qb     = Movie::whereNotNull('cover')->where('region', "港剧");
        $qb     = movie_query_filtered($qb);
        $movies = (clone $qb)->paginate(24)->withQueryString();
        return view('movie.type')
            ->with('movies', $movies)
            ->with('cate', "港剧")
            ->with('cate_id', 4);
    }

    public function dongman()
    {
        $qb     = Movie::whereNotNull('cover')->where('custom_type', '动漫');
        $qb     = movie_query_filtered($qb);
        $movies = $qb->paginate(24)->withQueryString();
        return view('movie.type')
            ->with('movies', $movies)
            ->with('cate', "动漫")
            ->with('cate_id', 1);
    }

    public function dianying()
    {
        $qb     = Movie::whereNotNull('cover')->where('custom_type', '电影');
        $qb     = movie_query_filtered($qb);
        $movies = $qb->paginate(24)->withQueryString();
        return view('movie.type')
            ->with('movies', $movies)
            ->with('cate', "电影")
            ->with('cate_id', 1);
    }

    public function dianshiju()
    {
        $qb     = Movie::whereNotNull('cover')->where('custom_type', '电视剧');
        $qb     = movie_query_filtered($qb);
        $movies = $qb->paginate(24)->withQueryString();
        return view('movie.type')
            ->with('movies', $movies)
            ->with('cate', "电视剧")
            ->with('cate_id', 1);
    }

    public function zongyi()
    {
        $qb     = Movie::whereNotNull('cover')->where('custom_type', '综艺');
        $qb     = movie_query_filtered($qb);
        $movies = $qb->paginate(24)->withQueryString();
        return view('movie.type')
            ->with('movies', $movies)
            ->with('cate', "综艺")
            ->with('cate_id', 1);
    }

    public function tongxing()
    {
        $qb     = Movie::whereNotNull('cover')->whereNull('is_neihan');
        $qb     = movie_query_filtered($qb);
        $movies = $qb->paginate(24)->withQueryString();
        return view('movie.type')
            ->with('movies', $movies)
            ->with('cate', "同性")
            ->with('cate_id', 1);
    }

    public function lunli()
    {
        $qb     = Movie::whereNotNull('cover')->where('is_neihan', true);
        $qb     = movie_query_filtered($qb);
        $movies = $qb->paginate(24)->withQueryString();
        return view('movie.type')
            ->with('movies', $movies)
            ->with('cate', "伦理")
            ->with('cate_id', 1);
    }

    public function qita()
    {
        $qb     = Movie::whereNotNull('cover')->whereNull('custom_type');
        $qb     = movie_query_filtered($qb);
        $movies = $qb->paginate(24)->withQueryString();
        return view('movie.type')
            ->with('movies', $movies)
            ->with('cate', "其他")
            ->with('cate_id', 1);
    }
}
