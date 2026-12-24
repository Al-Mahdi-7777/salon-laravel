<h1>Our Services 💅</h1>
<ul>
  @foreach ($services as $service)
    <li>
      {{ $service['name'] }} - {{ $service['price'] }} Lek
      <a href="/book?service={{ $service['name'] }}">Book this</a>
    </li>
  @endforeach
</ul>
<a href="/">Back Home</a>