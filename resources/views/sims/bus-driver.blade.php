<!DOCTYPE html>
<html>
<head>
    <title>Driver App</title>
</head>
<body>

<h2>🚌 Driver Tracking Active</h2>

<p>Please keep this app open</p>

<script>
function sendLocation(pos) {

    fetch('/sims/update-bus-location', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            latitude: pos.coords.latitude,
            longitude: pos.coords.longitude
        })
    });
}

navigator.geolocation.watchPosition(sendLocation,
    (err) => console.log(err),
    { enableHighAccuracy: true }
);
</script>

</body>
</html>
