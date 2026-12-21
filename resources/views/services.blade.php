<h1>Our Services 💅</h1>
<ul>
  @foreach ($services as $service)
    <li>{{ $service['name'] }} - {{ $service['price'] }} Lek</li>
  @endforeach
</ul>
<a href="/">Back Home</a>