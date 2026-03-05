<div class="services-list">
    <a href="{{ route('service.ngo') }}" class="{{ request()->routeIs('service.ngo') ? 'active' : '' }}">NGO</a>
    <a href="{{ route('service.business-franchise') }}" class="{{ request()->routeIs('service.business-franchise') ? 'active' : '' }}">Business Franchise</a>
    <a href="{{ route('service.real-estate') }}" class="{{ request()->routeIs('service.real-estate') ? 'active' : '' }}">Real Estate</a>
    <a href="{{ route('service.financial-services') }}" class="{{ request()->routeIs('service.financial-services') ? 'active' : '' }}">Financial Services</a>
</div>
