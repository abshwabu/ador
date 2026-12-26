<div class="column-menu">
  <ul>
    <li class="{{ request()->routeIs('about.index') ? 'on' : '' }}">
      <a href="{{ route('about.index') }}">About Company</a>
    </li>
    <li class="{{ request()->routeIs('process.index') ? 'on' : '' }}">
      <a href="{{ route('process.index') }}">How We Work</a>
    </li>
    <li class="{{ request()->routeIs('team.index') ? 'on' : '' }}">
      <a href="{{ route('team.index') }}">Leadership &amp; Team</a>
    </li>
    <li class="{{ request()->routeIs('showroom.index') ? 'on' : '' }}">
      <a href="{{ route('showroom.index') }}">Showroom &amp; Gallery</a>
    </li>
    <li class="{{ request()->routeIs('solutions.index') ? 'on' : '' }}">
      <a href="{{ route('solutions.index') }}">Whole-Home Solutions</a>
    </li>
  </ul>
</div>
