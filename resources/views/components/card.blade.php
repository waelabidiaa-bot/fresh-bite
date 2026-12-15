<div class="mycard ">

    @if($image)
        <img src="{{ $image }}"
             class="card-img-top"
             alt="{{ $name }}"
             style="height: 180px; object-fit: cover;">
    @endif

    <div class="card-body d-flex flex-column">

        <h5 class="card-title">
            {{ $name }}
        </h5>

        <p class="card-text">
            {{ $description }}
        </p>
        <p class="card-text">
            <strong>Price:</strong> ${{ number_format($price, 2) }}
        </p>

        

    </div>
</div>