@include('admin.adminNavbar')

<div class="card mb-3" style="max-width: 900px; margin-left:20%; margin-top:5%">
    <div class="row g-0">
      <div class="col-md-4">
        <img src="{{ $items->image }}" class="img-fluid rounded-start" alt="...">
      </div>
      <div class="col-md-8">
        <div class="card-body">
          <h5 class="card-title">{{$items->item_name}}</h5>
          <p class="card-text">{{$items->item_desc}}</p>
          <p class="card-text"><small class="text-muted">Price Rp.{{ number_format($items->price, 0, ',', '.') }}</small></p>
        </div>
        <div class="d-flex flex-column mt-3">
          <form action={{ url('orderAdmin', $items->id) }} method="POST">
              @csrf
              <button class="btn btn btn-sm" type="submit"
                  style="background-color: #FFE351; color:black; margin-left:2%">Buy</button>
          </form>
      </div>
      </div>
    </div>
  </div>

  <footer class=" text-center text-lg-start" style="margin-top: 19%">
    <div class="text-center p-3" style="background-color: #a7f5e0d7;">
      © Amazing E-Grocery 2023
    </div>
  </footer>
