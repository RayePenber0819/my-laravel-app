@extends('layouts.app')

@section('content')
<style>
  /* 背景のグラデーション + ふわっとアニメ */
  .hero-wrap {
    background: radial-gradient(1200px 600px at 10% 0%, #c6e6ff55, transparent 60%),
                radial-gradient(1000px 500px at 90% 10%, #ffd6e655, transparent 60%),
                linear-gradient(180deg, #ffffff, #f8fafc);
    animation: fadeIn 0.8s ease;
  }
  @keyframes fadeIn { from {opacity: 0; transform: translateY(6px);} to {opacity: 1; transform: translateY(0);} }

  /* ガラスカード */
  .glass {
    backdrop-filter: blur(10px);
    background: rgba(255,255,255,0.65);
    border: 1px solid rgba(255,255,255,0.6);
    box-shadow: 0 10px 30px rgba(16,24,40,.08);
    transition: transform .2s ease, box-shadow .2s ease;
  }
  .glass:hover { transform: translateY(-2px); box-shadow: 0 14px 38px rgba(16,24,40,.12); }

  /* ダークモード */
  @media (prefers-color-scheme: dark) {
    .hero-wrap {
      background: radial-gradient(1200px 600px at 10% 0%, #2e68ff33, transparent 60%),
                  radial-gradient(1000px 500px at 90% 10%, #ff4d8b33, transparent 60%),
                  linear-gradient(180deg, #0b1220, #111827);
    }
    .glass { background: rgba(17, 24, 39, 0.55); border-color: rgba(255,255,255,0.08); }
    .text-muted { color: #cbd5e1 !important; }
  }

  /* ふわっとトランジション */
  html, body, .card, .btn, a, .navbar { transition: background-color .25s ease, color .25s ease, border-color .25s ease; }
</style>

<header class="navbar navbar-expand-md sticky-top bg-transparent">
  <div class="container">
    <a class="navbar-brand mx-auto fw-bold" href="/" style="letter-spacing:.5px;">
      <i class="bi bi-check2-square me-2"></i>タスク管理
    </a>
  </div>
</header>

<section class="hero-wrap py-5">
  <div class="container py-4">
    <div class="row align-items-center g-4">
      <div class="col-lg-7">
        <div class="glass rounded-4 p-4 p-md-5">
          <h1 class="display-5 fw-bold mb-3">
            今日のタスクを、<br class="d-none d-md-inline">スマートに片付けよう。
          </h1>
          <p class="lead text-muted mb-4">
            直感的な操作で、作成・編集・完了までをスムーズに。  
            ダークモードにも自動対応。
          </p>

          <div class="d-flex gap-3 flex-wrap">
            <a href="{{ route('tasks.index') }}" class="btn btn-primary btn-lg">
              <i class="bi bi-list-check me-2"></i>タスク一覧へ
            </a>
            <a href="{{ route('tasks.create') }}" class="btn btn-outline-secondary btn-lg">
              <i class="bi bi-plus-circle me-2"></i>新規タスクを作成
            </a>
          </div>

          <div class="d-flex align-items-center gap-3 mt-4">
            <div class="d-flex align-items-center">
              <i class="bi bi-shield-check me-2"></i><small class="text-muted">安全・高速</small>
            </div>
            <div class="vr"></div>
            <div class="d-flex align-items-center">
              <i class="bi bi-moon-stars me-2"></i><small class="text-muted">自動ダークモード</small>
            </div>
            <div class="vr"></div>
            <div class="d-flex align-items-center">
              <i class="bi bi-cloud-arrow-up me-2"></i><small class="text-muted">拡張しやすい設計</small>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="glass rounded-4 p-4 h-100">
          <div class="row g-3">
            <div class="col-12">
              <div class="card glass border-0 position-relative">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div class="me-3 rounded-3 p-3 bg-light-subtle"><i class="bi bi-magic"></i></div>
                    <div>
                      <h6 class="mb-1">クイック操作</h6>
                      <small class="text-muted">完了切替はワンクリック</small>
                    </div>
                    <a class="stretched-link" href="{{ route('tasks.index') }}"></a>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-12">
              <div class="card glass border-0 position-relative">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div class="me-3 rounded-3 p-3 bg-light-subtle"><i class="bi bi-columns-gap"></i></div>
                    <div>
                      <h6 class="mb-1">わかりやすい一覧</h6>
                      <small class="text-muted">期日・優先度で並び替え</small>
                    </div>
                    <a class="stretched-link" href="{{ route('tasks.index') }}"></a>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-12">
              <div class="card glass border-0 position-relative">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div class="me-3 rounded-3 p-3 bg-light-subtle"><i class="bi bi-pen"></i></div>
                    <div>
                      <h6 class="mb-1">ストレスない編集</h6>
                      <small class="text-muted">インライン編集にも対応可</small>
                    </div>
                    <a class="stretched-link" href="{{ route('tasks.create') }}"></a>
                  </div>
                </div>
              </div>
            </div>
          </div><!-- row -->
        </div>
      </div>
    </div>
  </div>
</section>

<footer class="py-4">
  <div class="container text-center text-muted">
    <small>© {{ date('Y') }} Task Manager</small>
  </div>
</footer>
@endsection
