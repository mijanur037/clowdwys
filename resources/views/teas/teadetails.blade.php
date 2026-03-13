<x-layout>

    <h1 class="text-3xl">Tea Details Page</h1>

    <h2 class="text-4xl text-gray-400 pt-2">{{$tea['name']}}</h2>

    <p class="text-gray-600">Origin: {{$tea['origin']}}</p>
    <p class="text-gray-600">Flavor: {{$tea['flavor']}}</p>
    <p class="text-gray-600">Price: ${{$tea['price']}}</p>


    <a href="/teas"> Go Back</a>

</x-layout>