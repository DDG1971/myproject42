<a href='{{route('news.create')}}'>Create</a><br><br><br>
<ul>
    @foreach($news as $item)
        <li>
           title = {{$item->title}}
            <br>
            desc = {{$item->description}}
            <br>
            <a href="{{route('news.show',$item->id)}}">Детальная страница</a>
        </li>
    @endforeach
</ul>

