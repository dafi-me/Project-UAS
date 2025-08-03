@include('admin.adminNavbar')

<div class="row justify-content-space-between">
    @foreach ($item as $i)
        <div class="col"style="padding-top:10px">
            <div style="width: 17rem; height: 300px;  margin-left:45px;  align-items:center"
            class="card">
                <img style="width: 40%; height: 60%;" src="{{ $i->image }}" class="card-img-top"
                    alt="...">
                <div class="card-body" style="text-align:center">
                    <h5 class="card-title ">{{ $i->item_name }}</h5>
                    <a class=""  href="/DetailAdmin/{{$i->id}}">Detail</a>
                </div>
            </div>
        </div>
    @endforeach
    <div class="d-flex justify-content-center my-5">
        {{ $item->links()}}
    </div>
</div>

@include('footer')
