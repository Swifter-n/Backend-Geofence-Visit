<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Geofence Visit</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Roboto', sans-serif; background-color: #f0fdf4; } 
        html, body { height: 100%; margin: 0; overflow: hidden; }
        
        #map { z-index: 10; border-radius: 12px; }
        
       
        .sidebar-scroll::-webkit-scrollbar { width: 6px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: #86efac; border-radius: 4px; }
        .sidebar-scroll::-webkit-scrollbar-thumb:hover { background: #4ade80; }

        .geofence-tooltip {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid #22c55e;
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            color: #166534; /* Dark green */
            font-weight: 600;
            font-size: 13px;
            padding: 4px 8px;
            text-align: center;
        }
    </style>
</head>
<body class="flex flex-col md:flex-row h-screen antialiased text-gray-800">

    <!-- Sidebar -->
    <div class="w-full md:w-[400px] h-[45vh] md:h-full bg-white shadow-[4px_0_24px_rgba(0,0,0,0.04)] z-20 flex flex-col shrink-0 order-2 md:order-1 relative pb-6 md:pb-0">
        
        <!-- Header -->
        <div class="px-6 pt-6 pb-4 border-b border-green-50 shrink-0 bg-white">
            <div class="flex items-center gap-3 mb-2">
                <!-- <div class="w-10 h-10 rounded-xl bg-green-500 flex items-center justify-center shadow-lg shadow-green-500/30">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="white" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                </div> -->
                <div>
                    <h1 class="text-xl font-bold text-gray-900 tracking-tight">Geofence Visit TCL</h1>
                    <p class="text-xs text-green-600 font-medium">VisitMonitoring</p>
                </div>
            </div>
        </div>

        <div class="px-6 py-5 grid grid-cols-2 gap-4 shrink-0 bg-white">
            <div class="bg-green-50 rounded-2xl p-4 border border-green-100/50 hover:shadow-md transition duration-300">
                <p class="text-green-800/70 text-xs font-semibold uppercase tracking-wider mb-1">Active Geofences</p>
                <div class="flex items-end gap-2">
                    <span class="text-3xl font-bold text-green-700 leading-none">{{ count($radiusMaps) }}</span>
                    <span class="text-sm text-green-600 font-medium mb-0.5">Sites</span>
                </div>
            </div>
            <div class="bg-emerald-50 rounded-2xl p-4 border border-emerald-100/50 hover:shadow-md transition duration-300">
                <p class="text-emerald-800/70 text-xs font-semibold uppercase tracking-wider mb-1">Vehicles Tracked</p>
                <div class="flex items-end gap-2">
                    <span class="text-3xl font-bold text-emerald-700 leading-none">{{ count($vehicleData) }}</span>
                    <span class="text-sm text-emerald-600 font-medium mb-0.5">Active</span>
                </div>
            </div>
        </div>

        <!-- Recent Visits List -->
        <div class="flex-1 overflow-y-auto sidebar-scroll px-6 bg-white relative">
            <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide mb-4 sticky top-0 bg-white py-2 z-10 border-b border-gray-100">Visit History</h2>
            <div class="space-y-4 pb-6" id="recent-visits-list">
                
            </div>
        </div>
    </div>

    <!-- Main Map Area -->
    <div class="flex-1 h-[55vh] md:h-full bg-green-50/50 relative p-4 md:p-6 order-1 md:order-2 flex flex-col">

        <div class="absolute top-8 right-8 z-20 hidden md:flex gap-3">
            <div class="bg-white/90 backdrop-blur-md px-4 py-2 rounded-full shadow-sm border border-gray-100 flex items-center gap-2 text-sm font-medium text-gray-700">
                <span class="w-2.5 h-2.5 rounded-full bg-green-500 animate-pulse"></span>
                System Live
            </div>
        </div>

        <!-- The Map -->
        <div id="map" class="w-full h-full shadow-[0_8px_30px_rgb(0,0,0,0.08)] bg-white"></div>
    </div>


    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    
    <script>
        const map = L.map('map', { zoomControl: false }).setView([-6.2088, 106.8456], 9);
        
        L.control.zoom({ position: 'bottomright' }).addTo(map);

        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
            maxZoom: 19,
            attribution: '&copy; CARTO'
        }).addTo(map);

        const radiusMaps = @json($radiusMaps);
        const vehicleData = @json($vehicleData);

        const bounds = [];
        const recentVisits = [];

        radiusMaps.forEach(geofence => {
            if (geofence.latitude && geofence.longitude) {
                const latlng = [parseFloat(geofence.latitude), parseFloat(geofence.longitude)];
                const radius = parseFloat(geofence.radius);
                
                const circle = L.circle(latlng, {
                    color: '#22c55e', 
                    fillColor: '#86efac', 
                    fillOpacity: 0.25,
                    radius: radius,
                    weight: 2,
                    dashArray: '5, 5'
                }).addTo(map);

                circle.bindTooltip(geofence.site, {
                    permanent: true,
                    direction: 'center',
                    className: 'geofence-tooltip'
                });

                bounds.push(latlng);
            }
        });

        vehicleData.forEach(vehicle => {
            if (vehicle.latitude && vehicle.longitude) {
                const latlng = [parseFloat(vehicle.latitude), parseFloat(vehicle.longitude)];
                
                const isInside = vehicle.is_inside;
                const pinBgColor = isInside ? '#16a34a' : '#3b82f6'; 
                const pulseEffect = isInside ? '<div class="absolute inset-0 rounded-full border border-green-500 animate-ping opacity-75"></div>' : '';

                const vehicleIcon = L.divIcon({
                    className: 'vehicle-marker',
                    html: `
                        <div class="relative w-10 h-10 drop-shadow-lg flex items-center justify-center -translate-y-4">
                            ${pulseEffect}
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="${pinBgColor}" class="w-10 h-10 drop-shadow-md">
                                <path fill-rule="evenodd" d="M11.54 22.351l.07.04.028.016a.76.76 0 00.723 0l.028-.015.071-.041a16.975 16.975 0 001.144-.742 19.58 19.58 0 002.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 00-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 002.682 2.282 16.975 16.975 0 001.145.742zM12 13.5a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
                            </svg>
                            <!-- White dot in center of pin -->
                            <div class="absolute top-[35%] w-3 h-3 bg-white rounded-full"></div>
                        </div>
                    `,
                    iconSize: [40, 40],
                    iconAnchor: [20, 36] 
                });

                const marker = L.marker(latlng, { icon: vehicleIcon, zIndexOffset: isInside ? 1000 : 0 }).addTo(map);
                bounds.push(latlng);

                
                let statusBadge = isInside 
                    ? `<span class="px-2 py-0.5 rounded text-[10px] font-bold bg-green-100 text-green-700 uppercase tracking-wider border border-green-200">Inside</span>` 
                    : `<span class="px-2 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-600 uppercase tracking-wider border border-gray-200">Outside</span>`;

                let scheduleBadge = '';
                if (vehicle.delivery_type) {
                    if (vehicle.is_valid_schedule === true) {
                        scheduleBadge = `<span class="ml-auto px-1.5 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">Valid Day</span>`;
                    } else if (vehicle.is_valid_schedule === false) {
                        scheduleBadge = `<span class="ml-auto px-1.5 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-700 border border-rose-200">Invalid Day</span>`;
                    }
                }

                marker.bindPopup(`
                    <div class="font-sans min-w-[220px] p-1">
                        <div class="flex items-center justify-between mb-3 border-b border-gray-100 pb-2">
                            <strong class="text-gray-900 text-base">${vehicle.alias || vehicle.vehicle_id}</strong>
                            ${statusBadge}
                        </div>
                        
                        <div class="text-[13px] text-gray-600 space-y-2 mb-3">
                            <div class="flex justify-between"><span class="text-gray-400">Speed</span> <span class="font-medium text-gray-800">${vehicle.speed} km/h</span></div>
                            <div class="flex justify-between"><span class="text-gray-400">Update</span> <span class="font-medium text-gray-800">${vehicle.gps_time || '-'}</span></div>
                        </div>

                        ${isInside ? `
                            <div class="bg-green-50 rounded-lg p-2.5 border border-green-100/50 mb-2">
                                <span class="block text-[10px] uppercase text-green-600 font-bold tracking-wider mb-0.5">Current Site</span>
                                <span class="text-sm font-semibold text-green-800">${vehicle.geofence_site}</span>
                                
                            </div>
                        ` : ''}

                        ${vehicle.delivery_type ? `
                            <div class="flex items-center bg-gray-50 rounded-lg p-2.5 border border-gray-200/50">
                                <div>
                                    <span class="block text-[10px] uppercase text-gray-500 font-bold tracking-wider mb-0.5">Delivery Route</span>
                                    <span class="text-sm font-semibold text-gray-800">${vehicle.delivery_type}</span>
                                </div>
                                ${scheduleBadge}
                            </div>
                        ` : ''}
                    </div>
                `, { closeButton: false, offset: [0, -10], className: 'rounded-xl shadow-xl border-0' });

                // Construct recent visits data
                if (isInside) {
                    const timeOnly = vehicle.gps_time ? new Date(vehicle.gps_time).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}) : 'Just Now';
                    recentVisits.push({
                        type: 'IN',
                        location: vehicle.geofence_site,
                        time: timeOnly,
                        vehicleName: vehicle.alias || vehicle.vehicle_id
                    });
                }
            }
        });


        if (recentVisits.length === 0) {
            recentVisits.push({ type: '-', location: 'No Data', time: '-', vehicleName: '-' });
        }

        const visitsContainer = document.getElementById('recent-visits-list');
        recentVisits.forEach(visit => {
            const isEntry = visit.type === 'IN';
            const iconBg = isEntry ? 'bg-green-100 text-green-600' : 'bg-orange-100 text-orange-600';
            const iconSvg = isEntry 
                ? `<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />`
                : `<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />`;

            visitsContainer.innerHTML += `
                <div class="flex gap-4 items-start group">
                    <div class="mt-1 relative">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 ${iconBg} transition-transform group-hover:scale-110">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                ${iconSvg}
                            </svg>
                        </div>
                        <div class="absolute top-8 bottom-[-24px] left-1/2 w-[2px] bg-gray-100 -translate-x-1/2 group-last:hidden"></div>
                    </div>
                    <div class="bg-gray-50/80 rounded-xl p-3 flex-1 border border-gray-100 transition-colors group-hover:bg-green-50/50 group-hover:border-green-100">
                        <div class="flex justify-between items-start mb-1">
                            <span class="font-bold text-gray-900 text-sm">${visit.vehicleName}</span>
                            <span class="text-xs font-semibold text-gray-500">${visit.time}</span>
                        </div>
                        <p class="text-sm text-gray-600"><span class="text-xs font-medium uppercase ${isEntry ? 'text-green-600' : 'text-orange-600'}">${isEntry ? 'Entered' : 'Exited'}</span> ${visit.location}</p>
                    </div>
                </div>
            `;
        });

        if (bounds.length > 0) {
            map.fitBounds(bounds, { padding: [50, 50], maxZoom: 14 });
        }

        setTimeout(function() {
            window.location.reload();
        }, 300000);
    </script>
</body>
</html>