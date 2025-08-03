@include('admin.adminNavbar')


<section class="h-100 h-custom" style="background-color: whitesmoke;">
    <div class="container py-5 h-100">
      <div class="row d-flex justify-content-center align-items-center h-100">
        <div class="col">
          <div class="card">
            <div class="card-body p-4">

              <div class="row">
                <?php
                $subtotal = 0;
            ?>
                <div class="col-lg-7">

                  <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                      <p class="mb-1">Your Cart</p>
                    </div>
                  </div>

                  @foreach ($orders as $order)
                  <div class="card mb-3">
                    <div class="card-body">
                      <div class="d-flex justify-content-between">
                        <div class="d-flex flex-row align-items-center">
                          <div>
                            <img
                              src="{{$order->image}}"
                              class="img-fluid rounded-3" alt="Shopping item" style="width: 65px;">
                          </div>
                          <div class="ms-3">
                            <h5>{{$order->item_name}}</h5>
                          </div>
                        </div>
                        <div class="d-flex flex-row align-items-center">
                          <div style="width: 100px;">
                            <p class="mb-0">Rp.{{ number_format($order->price, 0, ',', '.') }}</p>
                          </div>
                          <a href="/deleteAdmin/{{ $order->item_id }}"
                            style="text-decoration: none;">Delete</a>
                        </div>
                      </div>
                      <?php
                            $subtotal += $order->price;
                        ?>
                    </div>
                  </div>
                  @endforeach

                </div>
                <div class="col-lg-5">
                    <form action="/checkoutAdmin" method="POST">
                    @csrf
                  <div class="card bg-light text-dark rounded-3">
                    <div class="card-body">
                      <h1>Total Harga</h1>
                      <hr class="my-4">

                      <div class="d-flex justify-content-between">
                        <p class="mb-2">Subtotal</p>
                        <p class="mb-2">Rp.{{ number_format($subtotal, 0, ',', '.') }}</p>
                      </div>

                      <button type="submit" class="btn btn-block btn-lg" style="background-color: #FFE03E">
                        <div class="d-flex justify-content-between">
                          <span>Checkout<i class="fas fa-long-arrow-alt-right ms-2"></i></span>
                        </div>
                      </button>

                    </div>
                  </div>
                </form>
                </div>

              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  @include('footer')
