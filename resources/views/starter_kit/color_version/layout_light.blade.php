@extends('layouts.master')

@section('title', 'Layout Light')

@section('css')
@endsection

@section('main_content')
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Layout Light</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('layout_light') }}">
                                <svg class="stroke-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-home') }}"></use>
                                </svg></a></li>
                        <li class="breadcrumb-item">Color version</li>
                        <li class="breadcrumb-item active">Layout light</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid starts-->
    <div class="container-fluid">
        <div class="row starter-main">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Kick start your project development !</h5>
                        <div class="card-header-right">
                            <ul class="list-unstyled card-option">
                                <li><i class="fa-solid fa-gear fa-spin"></i></li>
                                <li><i class="view-html fa-solid fa-code"></i></li>
                                <li><i class="icofont icofont-maximize full-card"></i></li>
                                <li><i class="icofont icofont-minus minimize-card"></i></li>
                                <li><i class="icofont icofont-refresh reload-card"></i></li>
                                <li><i class="icofont icofont-error close-card"></i></li>
                            </ul>
                        </div>
                    </div>


                    <!-- BOTON -->
                    <button type="button" class="btn btn-neutral text-accent fw-semibold text-sm" data-bs-toggle="modal"
                        data-bs-target="#modalExample">
                        <i class="bi bi-wallet me-1"></i> My wallet
                    </button>



                    <div class="modal" id="modalExample" tabindex="-1" aria-labelledby="modalExampleLabel"
                        aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content overflow-hidden">
                                <div class="modal-header">
                                    <div class="modal-title h4">My Cryptos</div>
                                    <div class="ms-auto text-xxs">
                                        <button type="button"
                                            class="btn-close bg-accent bg-opacity-0 bg-opacity-100-hover rounded-circle"
                                            data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <input type="text" class="form-control" placeholder="Search token or paste address"
                                            aria-label="Search">
                                    </div>
                                    <div class="list-group list-group-borderless">
                                        <div
                                            class="position-relative d-flex align-items-center gap-3 p-3 mx-n3 rounded bg-accent-hover">
                                            <div class="icon flex-none">
                                                <img src="https://assets.webpixels.io/img/crypto/color/btc.svg"
                                                    class="w-rem-10 h-rem-10" alt="..." />
                                            </div>
                                            <div class="d-flex flex-fill">
                                                <div>
                                                    <a href="#" class="stretched-link text-heading fw-bold">BTC</a>
                                                    <span class="d-block text-muted text-sm">Bitcoin</span>
                                                </div>
                                                <div class="ms-auto text-sm fw-semibold text-heading">
                                                    $23,000.00 USDC
                                                    <span class="d-block text-muted text-xs text-end">23.8 BTC</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="position-relative d-flex align-items-center gap-3 p-3 mx-n3 rounded bg-accent-hover">
                                            <div class="icon flex-none">
                                                <img src="https://assets.webpixels.io/img/crypto/color/eth.svg"
                                                    class="w-rem-10 h-rem-10" alt="..." />
                                            </div>
                                            <div class="d-flex flex-fill">
                                                <div>
                                                    <a href="#" class="stretched-link text-heading fw-bold">ETH</a>
                                                    <span class="d-block text-muted text-sm">Ethereum</span>
                                                </div>
                                                <div class="ms-auto text-sm fw-semibold text-heading">
                                                    $7,500.00 USDC
                                                    <span class="d-block text-muted text-xs text-end">1,200.50 ETH</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="position-relative d-flex align-items-center gap-3 p-3 mx-n3 rounded bg-accent-hover">
                                            <div class="icon flex-none">
                                                <img src="https://assets.webpixels.io/img/crypto/color/ada.svg"
                                                    class="w-rem-10 h-rem-10" alt="..." />
                                            </div>
                                            <div class="d-flex flex-fill">
                                                <div>
                                                    <a href="#" class="stretched-link text-heading fw-bold">ADA</a>
                                                    <span class="d-block text-muted text-sm">Cardano</span>
                                                </div>
                                                <div class="ms-auto text-sm fw-semibold text-heading">
                                                    $33,500.00 USDC
                                                    <span class="d-block text-muted text-xs text-end">10,930.00 ADA</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="position-relative d-flex align-items-center gap-3 p-3 mx-n3 rounded bg-accent-hover">
                                            <div class="icon flex-none">
                                                <img src="https://assets.webpixels.io/img/crypto/color/bnb.svg"
                                                    class="w-rem-10 h-rem-10" alt="..." />
                                            </div>
                                            <div class="d-flex flex-fill">
                                                <div>
                                                    <a href="#" class="stretched-link text-heading fw-bold">BNB</a>
                                                    <span class="d-block text-muted text-sm">Binance</span>
                                                </div>
                                                <div class="ms-auto text-sm fw-semibold text-heading">
                                                    $5,500.00 USDC
                                                    <span class="d-block text-muted text-xs text-end">200 BNB</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="position-relative d-flex align-items-center gap-3 p-3 mx-n3 rounded bg-accent-hover">
                                            <div class="icon flex-none">
                                                <img src="https://assets.webpixels.io/img/crypto/color/sol.svg"
                                                    class="w-rem-10 h-rem-10" alt="..." />
                                            </div>
                                            <div class="d-flex flex-fill">
                                                <div>
                                                    <a href="#" class="stretched-link text-heading fw-bold">SOL</a>
                                                    <span class="d-block text-muted text-sm">Solana</span>
                                                </div>
                                                <div class="ms-auto text-sm fw-semibold text-heading">
                                                    $5,500.00 USDC
                                                    <span class="d-block text-muted text-xs text-end">200 SOL</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer bg-body-tertiary d-flex justify-content-center">
                                    <button class="btn btn-sm btn-neutral">
                                        <i class="bi bi-gear me-2"></i>Manage tokens
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
  <table class="table table-nowrap  ">
    <thead class="">
      <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Department</th>
        <th>Quantity</th>
        <th>Amount</th>
        <th>Payment Method</th>
        <th>Status</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>
          #1001
        </td>
        <td>
          Alice Johnson
        </td>
        <td>
          Electronics
        </td>
        <td>
          3
        </td>
        <td>
          $350.00
        </td>
        <td>
          Credit Card
        </td>
        <td>
          <span class="badge text-warning-emphasis bg-warning-subtle border border-warning-subtle rounded-pill">
            Processing
          </span>
        </td>
        <td class="text-end">
          <div class="hstack gap-2 justify-content-end">
            <a href="#" class="btn 
btn-xs btn-square btn-neutral">
              <i class="bi bi-pencil"></i>
            </a>
            <button type="button" class="btn 
btn-xs btn-square btn-neutral text-danger-hover border-danger-hover">
              <i class="bi bi-trash"></i>
            </button>
          </div>
        </td>
      </tr>
      <tr>
        <td>
          #1002
        </td>
        <td>
          Michael Stevens
        </td>
        <td>
          Home Appliances
        </td>
        <td>
          5
        </td>
        <td>
          $1,250.00
        </td>
        <td>
          PayPal
        </td>
        <td>
          <span class="badge text-success-emphasis bg-success-subtle border border-success-subtle rounded-pill">
            Shipped
          </span>
        </td>
        <td class="text-end">
          <div class="hstack gap-2 justify-content-end">
            <a href="#" class="btn 
btn-xs btn-square btn-neutral">
              <i class="bi bi-pencil"></i>
            </a>
            <button type="button" class="btn 
btn-xs btn-square btn-neutral text-danger-hover border-danger-hover">
              <i class="bi bi-trash"></i>
            </button>
          </div>
        </td>
      </tr>
      <tr>
        <td>
          #1003
        </td>
        <td>
          Rachel Green
        </td>
        <td>
          Fashion
        </td>
        <td>
          1
        </td>
        <td>
          $120.00
        </td>
        <td>
          Credit Card
        </td>
        <td>
          <span class="badge text-danger-emphasis bg-danger-subtle border border-danger-subtle rounded-pill">
            Pending Payment
          </span>
        </td>
        <td class="text-end">
          <div class="hstack gap-2 justify-content-end">
            <a href="#" class="btn 
btn-xs btn-square btn-neutral">
              <i class="bi bi-pencil"></i>
            </a>
            <button type="button" class="btn 
btn-xs btn-square btn-neutral text-danger-hover border-danger-hover">
              <i class="bi bi-trash"></i>
            </button>
          </div>
        </td>
      </tr>
      <tr>
        <td>
          #1004
        </td>
        <td>
          Laura Smith
        </td>
        <td>
          Sports
        </td>
        <td>
          2
        </td>
        <td>
          $560.00
        </td>
        <td>
          Bank Transfer
        </td>
        <td>
          <span class="badge text-success-emphasis bg-success-subtle border border-success-subtle rounded-pill">
            Delivered
          </span>
        </td>
        <td class="text-end">
          <div class="hstack gap-2 justify-content-end">
            <a href="#" class="btn 
btn-xs btn-square btn-neutral">
              <i class="bi bi-pencil"></i>
            </a>
            <button type="button" class="btn 
btn-xs btn-square btn-neutral text-danger-hover border-danger-hover">
              <i class="bi bi-trash"></i>
            </button>
          </div>
        </td>
      </tr>
      <tr>
        <td>
          #1005
        </td>
        <td>
          James Brown
        </td>
        <td>
          Electronics
        </td>
        <td>
          2
        </td>
        <td>
          $320.00
        </td>
        <td>
          Credit Card
        </td>
        <td>
          <span class="badge text-secondary-emphasis bg-secondary-subtle border border-secondary-subtle rounded-pill">
            Cancelled
          </span>
        </td>
        <td class="text-end">
          <div class="hstack gap-2 justify-content-end">
            <a href="#" class="btn 
btn-xs btn-square btn-neutral">
              <i class="bi bi-pencil"></i>
            </a>
            <button type="button" class="btn 
btn-xs btn-square btn-neutral text-danger-hover border-danger-hover">
              <i class="bi bi-trash"></i>
            </button>
          </div>
        </td>
      </tr>
      <tr>
        <td>
          #1006
        </td>
        <td>
          Emily Clark
        </td>
        <td>
          Gaming
        </td>
        <td>
          4
        </td>
        <td>
          $890.00
        </td>
        <td>
          PayPal
        </td>
        <td>
          <span class="badge text-warning-emphasis bg-warning-subtle border border-warning-subtle rounded-pill">
            Processing
          </span>
        </td>
        <td class="text-end">
          <div class="hstack gap-2 justify-content-end">
            <a href="#" class="btn 
btn-xs btn-square btn-neutral">
              <i class="bi bi-pencil"></i>
            </a>
            <button type="button" class="btn 
btn-xs btn-square btn-neutral text-danger-hover border-danger-hover">
              <i class="bi bi-trash"></i>
            </button>
          </div>
        </td>
      </tr>
      <tr>
        <td>
          #1007
        </td>
        <td>
          Jacob Lee
        </td>
        <td>
          Fashion
        </td>
        <td>
          1
        </td>
        <td>
          $150.00
        </td>
        <td>
          Credit Card
        </td>
        <td>
          <span class="badge text-success-emphasis bg-success-subtle border border-success-subtle rounded-pill">
            Shipped
          </span>
        </td>
        <td class="text-end">
          <div class="hstack gap-2 justify-content-end">
            <a href="#" class="btn 
btn-xs btn-square btn-neutral">
              <i class="bi bi-pencil"></i>
            </a>
            <button type="button" class="btn 
btn-xs btn-square btn-neutral text-danger-hover border-danger-hover">
              <i class="bi bi-trash"></i>
            </button>
          </div>
        </td>
      </tr>
      <tr>
        <td>
          #1008
        </td>
        <td>
          Oliver Davis
        </td>
        <td>
          Electronics
        </td>
        <td>
          3
        </td>
        <td>
          $1,020.00
        </td>
        <td>
          Bank Transfer
        </td>
        <td>
          <span class="badge text-success-emphasis bg-success-subtle border border-success-subtle rounded-pill">
            Delivered
          </span>
        </td>
        <td class="text-end">
          <div class="hstack gap-2 justify-content-end">
            <a href="#" class="btn 
btn-xs btn-square btn-neutral">
              <i class="bi bi-pencil"></i>
            </a>
            <button type="button" class="btn 
btn-xs btn-square btn-neutral text-danger-hover border-danger-hover">
              <i class="bi bi-trash"></i>
            </button>
          </div>
        </td>
      </tr>
      <tr>
        <td>
          #1009
        </td>
        <td>
          Jessica Kim
        </td>
        <td>
          Home Appliances
        </td>
        <td>
          2
        </td>
        <td>
          $410.00
        </td>
        <td>
          Credit Card
        </td>
        <td>
          <span class="badge text-danger-emphasis bg-danger-subtle border border-danger-subtle rounded-pill">
            Pending Payment
          </span>
        </td>
        <td class="text-end">
          <div class="hstack gap-2 justify-content-end">
            <a href="#" class="btn 
btn-xs btn-square btn-neutral">
              <i class="bi bi-pencil"></i>
            </a>
            <button type="button" class="btn 
btn-xs btn-square btn-neutral text-danger-hover border-danger-hover">
              <i class="bi bi-trash"></i>
            </button>
          </div>
        </td>
      </tr>
      <tr>
        <td>
          #1010
        </td>
        <td>
          Daniel Moore
        </td>
        <td>
          Gaming
        </td>
        <td>
          6
        </td>
        <td>
          $1,500.00
        </td>
        <td>
          PayPal
        </td>
        <td>
          <span class="badge text-success-emphasis bg-success-subtle border border-success-subtle rounded-pill">
            Shipped
          </span>
        </td>
        <td class="text-end">
          <div class="hstack gap-2 justify-content-end">
            <a href="#" class="btn 
btn-xs btn-square btn-neutral">
              <i class="bi bi-pencil"></i>
            </a>
            <button type="button" class="btn 
btn-xs btn-square btn-neutral text-danger-hover border-danger-hover">
              <i class="bi bi-trash"></i>
            </button>
          </div>
        </td>
      </tr>
    </tbody>
  </table>
</div>








                    <div class="card-body">
                        <p>Getting start with your project custom requirements using a ready template which is quite
                            difficult and time taking process, Cuba Admin provides useful features to kick start your
                            project development with no efforts !</p>
                        <ul>
                            <li>
                                <p>Cuba Admin provides you getting start pages with different layouts, use the layout as per
                                    your custom requirements and just change the branding, menu & content.</p>
                            </li>
                            <li>
                                <p>Every components in Cuba Admin are decoupled, it means use only components you actually
                                    need! Remove unnecessary and extra code easily just by excluding the path to specific
                                    SCSS, JS file.</p>
                            </li>
                            <li>
                                <p>It use PUG as template engine to generate pages and whole template quickly using node js.
                                    Save your time for doing the common changes for each page (i.e menu, branding and
                                    footer) by generating template with pug.</p>
                            </li>
                        </ul>
                        <div class="code-box-copy">
                            <button class="code-box-copy__btn btn-clipboard" data-clipboard-target="#example-head"
                                title="Copy"><i class="icofont icofont-copy-alt"></i></button>
                            <pre><code class="language-html" id="example-head">&lt;!-- Cod Box Copy begin --&gt;
    &lt;p&gt;Getting start with your project custom requirements using a ready template which is quite difficult and time taking process, Cuba Admin provides useful features to kick start your project development with no efforts !&lt;/p&gt;
    &lt;ul&gt;
    &lt;li&gt;&lt;p&gt;Cuba Admin provides you getting start pages with different layouts, use the layout as per your custom requirements and just change the branding, menu & content.&lt;/p&gt;&lt;/li&gt;
    &lt;li&gt;&lt;p&gt;Every components in Cuba Admin are decoupled, it means use only components you actually need! Remove unnecessary and extra code easily just by excluding the path to specific SCSS, JS file.&lt;/p&gt;&lt;/li&gt;
    &lt;li&gt;&lt;p&gt;It use PUG as template engine to generate pages and whole template quickly using node js. Save your time for doing the common changes for each page (i.e menu, branding and footer) by generating template with pug.&lt;/p&gt;&lt;/li&gt;
    &lt;/ul&gt;
    &lt;!-- Cod Box Copy end --&gt;</code></pre>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h5>What is starter kit ?</h5>
                        <div class="card-header-right">
                            <ul class="list-unstyled card-option">
                                <li><i class="fa-solid fa-gear fa-spin"></i></li>
                                <li><i class="view-html fa-solid fa-code"></i></li>
                                <li><i class="icofont icofont-maximize full-card"></i></li>
                                <li><i class="icofont icofont-minus minimize-card"></i></li>
                                <li><i class="icofont icofont-refresh reload-card"></i></li>
                                <li><i class="icofont icofont-error close-card"></i></li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body">
                        <p>Starter kit is a set of pages with different layouts, useful for your next project to start
                            development process from scratch with no time.</p>
                        <ul>
                            <li>
                                <p>Each layout includes basic components only.</p>
                            </li>
                            <li>
                                <p>Select your choice of layout from starter kit, customize it with optional changes like
                                    colors and branding, add required dependency only.</p>
                            </li>
                            <li>
                                <p>Using template engine to generate whole template quickly with your selected layout and
                                    other custom changes. </p>
                            </li>
                        </ul>
                        <div class="code-box-copy">
                            <button class="code-box-copy__btn btn-clipboard" data-clipboard-target="#example-head1"
                                title="Copy"><i class="icofont icofont-copy-alt"></i></button>
                            <pre><code class="language-html" id="example-head1">&lt;!-- Cod Box Copy begin --&gt;
    &lt;p&gt;Starter kit is a set of pages with different layouts, useful for your next project to start development process from scratch with no time. &lt;/p&gt;
    &lt;ul&gt;
    &lt;li&gt;&lt;p&gt;Each layout includes basic components only.&lt;/p&gt;&lt;/li&gt;
    &lt;li&gt;&lt;p&gt;Select your choice of layout from starter kit, customize it with optional changes like colors and branding, add required dependency only.&lt;/p&gt;&lt;/li&gt;
    &lt;li&gt;&lt;p&gt;Using template engine to generate whole template quickly with your selected layout and other custom changes.&lt;/p&gt;&lt;/li&gt;
    &lt;/ul&gt;
    &lt;!-- Cod Box Copy end --&gt;</code></pre>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h5>How to use starter kit ?</h5>
                        <div class="card-header-right">
                            <ul class="list-unstyled card-option">
                                <li><i class="fa-solid fa-gear fa-spin"></i></li>
                                <li><i class="view-html fa-solid fa-code"></i></li>
                                <li><i class="icofont icofont-maximize full-card"></i></li>
                                <li><i class="icofont icofont-minus minimize-card"></i></li>
                                <li><i class="icofont icofont-refresh reload-card"></i></li>
                                <li><i class="icofont icofont-error close-card"></i></li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body">
                        <p><span class="f-w-600">HTML</span></p>
                        <p>If you know just HTML, select your choice of layout from starter kit folder, customize it with
                            optional changes like colors and branding, add required dependency only.</p>
                        <p><span class="f-w-600">PUG</span></p>
                        <p>To use PUG it required node.js and basic knowledge of using it. Using PUG as template engine to
                            generate whole template quickly with your selected layout and other custom changes. To getting
                            start with PUG usage & template generating process please refer template documentation.</p>
                        <div class="alert alert-primary inverse" role="alert"><i class="icon-info-alt"></i>
                            <h5>Tips!</h5>
                            <p>Hideable navbar option is available for fixed navbar with static navigation only. Works in
                                top and bottom positions, single and multiple navbars.</p>
                        </div>
                        <div class="code-box-copy">
                            <button class="code-box-copy__btn btn-clipboard" data-clipboard-target="#example-head2"
                                title="Copy"><i class="icofont icofont-copy-alt"></i></button>
                            <pre><code class="language-html" id="example-head2">&lt;!-- Cod Box Copy begin --&gt;
    &lt;p&gt;&lt;span class="f-w-600"&gt;HTML&lt;/span&gt;&lt;/p&gt;
    &lt;p&gt;If you know just HTML, select your choice of layout from starter kit folder, customize it with optional changes like colors and branding, add required dependency only.&lt;/p&gt;
    &lt;p&gt;&lt;span class="f-w-600"&gt;PUG&lt;/span&gt;&lt;/p&gt;
    &lt;p&gt;To use PUG it required node.js and basic knowledge of using it. Using PUG as template engine to generate whole template quickly with your selected layout and other custom changes. To getting start with PUG usage & template generating process please refer template documentation.&lt;/p&gt;
    &lt;div class="alert alert-primary inverse" role="alert"&gt;
    &lt;i class="icon-info-alt"&gt;&lt;/i&gt;
    &lt;h5&gt;Tips!&lt;/h5&gt;
    &lt;p&gt;Hideable navbar option is available for fixed navbar with static navigation only. Works in top and bottom positions, single and multiple navbars.&lt;/p&gt;
    &lt;/div&gt;
    &lt;!-- Cod Box Copy end --&gt;</code></pre>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Simple Card</h5>
                    </div>
                    <div class="card-body">
                        <h6 class="mb-2">HTML Content Presents</h6>
                        <p><strong>Create an account</strong> on the chosen ticketing platform and set up your workspace.
                            Customize it according to your projects and team, if applicable. Set permissions and access
                            levels for team members and clients, if necessary.<em>Individual pieces of software called
                                WordPress plugins</em> let you extend the functionality of your website. You may install
                            each of these pieces of software on your<code> WordPress website </code><a href="#!">they
                                are using support</a> the widget before adding it. It's conceivable that the issue is
                            brought on by a lack of functionality.</p>
                        <h6 class="mb-2">Header Level 2</h6>
                        <ol>
                            <li>Every screen size is accommodated with a responsive website</li>
                            <li>Coding is the art of engineering</li>
                        </ol>
                        <div class="figure d-block">
                            <blockquote class="blockquote">
                                <p>The usefulness and usability of a website, not its aesthetic design, define its success
                                    or failure. User-centric design has become the norm for effective and financially
                                    motivated web design since the visitor to the website is the only one who clicks the
                                    mouse and thus determines everything. After all, a feature might as well not exist if
                                    people can't utilize it.</p>
                            </blockquote>
                        </div>
                        <h4 class="mb-2">Header Level<span> 3</span></h4>
                        <ul>
                            <li>Plugins and tools for seamless WordPress integration</li>
                            <li>Stars require darkness to shine.</li>
                        </ul>
                        <pre>#header h1 a {
      display: block;
      width: 300px;
      height: 80px;
    }</pre>
                        <dl>
                            <dt>Definition list</dt>
                            <dd>It is used to systematically arrange and convey words and the meanings that go with them.
                                Typically, there are two basic components to a definition list: the word or "defined term"
                                and the associated definition or "description."</dd>
                            <dt>Meta tags in wordPress</dt>
                            <dd>Security Scan: Protecting Against Vulnerabilities.</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>With Header</h5>
                    </div>
                    <div class="card-body">
                        <h5>Content title</h5>
                        <p>Add a heading to card with <code>.card-header</code> class</p>
                        <p>You may also include any &lt;h1&gt;-&lt;h6&gt; with a <code>.card-header </code> &
                            <code>.card-title</code> class to add heading.
                        </p>
                        <p>While there is no right or incorrect response, a professional designer should be well-versed in
                            UX and be able to provide a complete end-to-end UX design process.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header card-no-border">
                        <h5>With Header & No Border</h5>
                    </div>
                    <div class="card-body">
                        <h5>Content title</h5>
                        <p>Add a heading to card with <code>.card-header </code> class & without header
                            border<code>.border-bottom-0</code> class.</p>
                        <p>You may also include any &lt;h1&gt;-&lt;h6&gt; with a <code>.card-header </code> &
                            <code>.card-title</code> class to add heading.
                        </p>
                        <p>Gingerbread brownie sweet roll cheesecake chocolate cake jelly beans marzipan gummies dessert.
                            Jelly beans sugar plum cheesecake cookie oat cake soufflé.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid Ends-->
@endsection

@section('scripts')

@endsection