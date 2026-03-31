@extends('layouts.app')

@section('title', 'Modifier le client')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="anonymous" />
@endpush

@section('content')
<div class="max-w-2xl">
    <form method="POST" action="{{ route('commercial.clients.update', $client) }}" class="bg-white rounded-xl shadow p-6 space-y-4" id="client-form">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="nom" class="block text-sm font-medium text-slate-700 mb-1">Nom</label>
                <input type="text" name="nom" id="nom" value="{{ old('nom', $client->nom) }}" required class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                @error('nom')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="prenom" class="block text-sm font-medium text-slate-700 mb-1">Prénom</label>
                <input type="text" name="prenom" id="prenom" value="{{ old('prenom', $client->prenom) }}" required class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                @error('prenom')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $client->email) }}" required class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                @error('email')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Mot de passe (laisser vide pour garder)</label>
                <input type="password" name="password" id="password" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                @error('password')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
        <div>
            <label for="telephone" class="block text-sm font-medium text-slate-700 mb-1">Téléphone</label>
            <input type="text" name="telephone" id="telephone" value="{{ old('telephone', $client->telephone) }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            @error('telephone')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="adresse" class="block text-sm font-medium text-slate-700 mb-1">Adresse</label>
            <textarea name="adresse" id="adresse" rows="2" class="w-full px-3 py-2 border border-slate-300 rounded-lg">{{ old('adresse', $client->adresse) }}</textarea>
            @error('adresse')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Emplacement du client</label>
            <p class="text-slate-500 text-sm mb-1">Cliquez sur la carte pour placer le marqueur (vous pouvez le déplacer).</p>
            <div id="map" style="height: 400px; margin-top: 10px; border-radius: 0.5rem; border: 1px solid #e2e8f0;"></div>
            <p id="map-coords-display" class="text-slate-500 text-sm mt-2 hidden">Coordonnées : <span id="map-coords-text"></span></p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="latitude" class="block text-sm font-medium text-slate-700 mb-1">Latitude</label>
                <input type="text" name="latitude" id="latitude" value="{{ old('latitude', $client->latitude) }}" readonly class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-slate-50">
                @error('latitude')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="longitude" class="block text-sm font-medium text-slate-700 mb-1">Longitude</label>
                <input type="text" name="longitude" id="longitude" value="{{ old('longitude', $client->longitude) }}" readonly class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-slate-50">
                @error('longitude')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="pt-2">
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="bloque" value="1" {{ old('bloque', $client->bloque ?? false) ? 'checked' : '' }} class="h-4 w-4">
                <span class="text-sm text-slate-700">Bloquer ce client</span>
            </label>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Enregistrer</button>
            <a href="{{ route('commercial.clients.index') }}" class="px-4 py-2 border border-slate-300 rounded-lg hover:bg-slate-50">Annuler</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin="anonymous"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  // Center: Algeria
  var defaultCenter = [36.2632783, 6.5950881];
  var defaultZoom = 15;

  var map = L.map('map').setView(defaultCenter, defaultZoom);

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
  }).addTo(map);

  var marker = null;
  var latInput = document.getElementById('latitude');
  var lngInput = document.getElementById('longitude');
  var coordsDisplay = document.getElementById('map-coords-display');
  var coordsText = document.getElementById('map-coords-text');

  function updateCoordinates(lat, lng) {
    latInput.value = lat.toFixed(6);
    lngInput.value = lng.toFixed(6);
    coordsText.textContent = lat.toFixed(6) + ', ' + lng.toFixed(6);
    coordsDisplay.classList.remove('hidden');
  }

  function placeMarker(latlng) {
    if (marker) {
      map.removeLayer(marker);
    }
    marker = L.marker(latlng, { draggable: true }).addTo(map);
    updateCoordinates(latlng.lat, latlng.lng);

    marker.on('dragend', function () {
      var pos = marker.getLatLng();
      updateCoordinates(pos.lat, pos.lng);
    });
  }

  map.on('click', function (e) {
    placeMarker(e.latlng);
  });

  // Pre-fill from existing client coords or old() if validation failed
  var oldLat = latInput.value;
  var oldLng = lngInput.value;
  if (oldLat && oldLng) {
    var lat = parseFloat(oldLat);
    var lng = parseFloat(oldLng);
    if (!isNaN(lat) && !isNaN(lng)) {
      placeMarker([lat, lng]);
      map.setView([lat, lng], 14);
    }
  }

  // Optional: center on user location if no existing coords
  if (!oldLat || !oldLng) {
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(
        function (pos) {
          var userLat = pos.coords.latitude;
          var userLng = pos.coords.longitude;
          map.setView([userLat, userLng], 10);
        },
        function () { /* ignore error, keep default center */ }
      );
    }
  }
});
</script>
@endpush
