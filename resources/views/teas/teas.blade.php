<x-layout>
    <h1>Teas</h1>

    <ul>
        @foreach($teas as $tea)
            <a href="/teas/{{$tea['id']}}">
                <li class="text-xl text-gray-400">{{$tea['name']}}</li>
            </a>
                
        @endforeach
    </ul>


</x-layout>