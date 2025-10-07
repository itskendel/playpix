<x-app-layout>
    <x-slot name="header">
        <nav aria-label="breadcrumb">
            <ol class="flex items-center text-gray-400">
                <li class="flex items-center text-sm">
                    <a href="{{ route('dashboard') }}" class="hover:text-white transition-colors">Admin</a>
                    <span class="mx-2">/</span>
                </li>
                <li class="flex items-center text-sm text-white">
                    Dashboard
                </li>
            </ol>
        </nav>
    </x-slot>

    <div class="py-4 p-4">
        {{-- <h1 class="max-w-7xl mx-auto sm:px-6 lg:px-8 text-white text-xl font-bold">Hello there, {{ auth()->user()->name }}</h1> --}}

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Statistics Cards -->
            <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Users Card -->
                <div class="bg-gradient-to-br from-purple-600 to-blue-500 rounded-lg shadow-xl p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-white/60 text-sm">Total Users</p>
                            <h3 class="text-2xl font-bold text-white">{{ \App\Models\User::count() }}</h3>
                        </div>
                        <div class="bg-white/20 rounded-full p-3">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Videos Card -->
                <div class="bg-gradient-to-br from-pink-600 to-red-500 rounded-lg shadow-xl p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-white/60 text-sm">Total Videos</p>
                            <h3 class="text-2xl font-bold text-white">{{ \App\Models\Video::count() }}</h3>
                        </div>
                        <div class="bg-white/20 rounded-full p-3">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Photos Card -->
                <div class="bg-gradient-to-br from-yellow-600 to-orange-500 rounded-lg shadow-xl p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-white/60 text-sm">Total Photos</p>
                            <h3 class="text-2xl font-bold text-white">{{ \App\Models\Photo::count() }}</h3>
                        </div>
                        <div class="bg-white/20 rounded-full p-3">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Cast Card -->
                <div class="bg-gradient-to-br from-green-600 to-teal-500 rounded-lg shadow-xl p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-white/60 text-sm">Total Cast</p>
                            <h3 class="text-2xl font-bold text-white">{{ \App\Models\Character::count() }}</h3>
                        </div>
                        <div class="bg-white/20 rounded-full p-3">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Line Chart -->
                <div class="relative lg:col-span-3 flex flex-col rounded-xl bg-gray-800 text-white shadow-md">
                    <div
                        class="relative mx-4 mt-4 flex flex-col gap-4 overflow-hidden rounded-none bg-transparent bg-clip-border text-gray-700 shadow-none md:flex-row md:items-center">
                        <div class="w-max rounded-lg bg-gray-900 p-5 text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-6 w-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6.429 9.75L2.25 12l4.179 2.25m0-4.5l5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L21.75 12l-4.179 2.25m0 0l4.179 2.25L12 21.75 2.25 16.5l4.179-2.25m11.142 0l-5.571 3-5.571-3">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h6
                                class="block font-sans text-base font-semibold leading-relaxed tracking-normal text-white/80 antialiased">
                                Line Chart
                            </h6>
                            <p
                                class="block max-w-sm font-sans text-sm font-normal leading-normal text-white/50 antialiased">
                                Visualize your data in a simple way using the
                                @material-tailwind/html chart plugin.
                            </p>
                        </div>
                    </div>
                    <div class="pt-6 px-2 pb-0">
                        <div id="line-chart"></div>
                    </div>
                </div>

                <!-- Bar Chart : top artist -->
                <div class="relative flex flex-col rounded-xl bg-gray-800 text-white shadow-md">
                    <div
                        class="relative mx-4 mt-4 flex flex-col gap-4 overflow-hidden rounded-none bg-transparent bg-clip-border text-gray-700 shadow-none md:flex-row md:items-center">
                        <div class="w-max rounded-lg bg-gray-900 p-5 text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-6 w-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6.429 9.75L2.25 12l4.179 2.25m0-4.5l5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L21.75 12l-4.179 2.25m0 0l4.179 2.25L12 21.75 2.25 16.5l4.179-2.25m11.142 0l-5.571 3-5.571-3">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h6
                                class="block font-sans text-base font-semibold leading-relaxed tracking-normal text-white/80 antialiased">
                                TOP 3 ARTIST
                            </h6>
                            <p
                                class="block max-w-sm font-sans text-sm font-normal leading-normal text-white/50 antialiased">
                                Visualize your data in a simple way using the
                                @material-tailwind/html chart plugin.
                            </p>
                        </div>
                    </div>
                    <div class="pt-6 px-2 pb-0">
                        <div id="bar-chart"></div>
                    </div>
                </div>

                <!-- Pie Chart : top videos-->
                <div class="relative flex flex-col rounded-xl bg-gray-800 text-white shadow-md">
                    <div
                        class="relative mx-4 mt-4 flex flex-col gap-4 overflow-hidden rounded-none bg-transparent bg-clip-border text-gray-700 shadow-none md:flex-row md:items-center">
                        <div class="w-max rounded-lg bg-gray-900 p-5 text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-6 w-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6.429 9.75L2.25 12l4.179 2.25m0-4.5l5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L21.75 12l-4.179 2.25m0 0l4.179 2.25L12 21.75 2.25 16.5l4.179-2.25m11.142 0l-5.571 3-5.571-3">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h6
                                class="block font-sans text-base font-semibold leading-relaxed tracking-normal text-white/80 antialiased">
                                Line Chart
                            </h6>
                            <p
                                class="block max-w-sm font-sans text-sm font-normal leading-normal text-white/50 antialiased">
                                Visualize your data in a simple way using the
                                @material-tailwind/html chart plugin.
                            </p>
                        </div>
                    </div>
                    <div class="pt-6 px-2 pb-0">
                        <div id="pie-chart"></div>
                    </div>
                </div>

                <!-- Donut Chart : top photos -->
                <div class="relative flex flex-col rounded-xl bg-gray-800 text-white shadow-md">
                    <div
                        class="relative mx-4 mt-4 flex flex-col gap-4 overflow-hidden rounded-none bg-transparent bg-clip-border text-gray-700 shadow-none md:flex-row md:items-center">
                        <div class="w-max rounded-lg bg-gray-900 p-5 text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-6 w-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6.429 9.75L2.25 12l4.179 2.25m0-4.5l5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L21.75 12l-4.179 2.25m0 0l4.179 2.25L12 21.75 2.25 16.5l4.179-2.25m11.142 0l-5.571 3-5.571-3">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h6
                                class="block font-sans text-base font-semibold leading-relaxed tracking-normal text-white/80 antialiased">
                                Line Chart
                            </h6>
                            <p
                                class="block max-w-sm font-sans text-sm font-normal leading-normal text-white/50 antialiased">
                                Visualize your data in a simple way using the
                                @material-tailwind/html chart plugin.
                            </p>
                        </div>
                    </div>
                    <div class="pt-6 px-2 pb-0">
                        <div id="donut-chart"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const lineChartOptions = {
                series: [{
                    name: "Views",
                    data: @json(array_values($overallViews->toArray())),
                }],
                chart: {
                    type: "line",
                    height: 240,
                    toolbar: {
                        show: false
                    },
                    background: 'transparent',
                    zoom: {
                        enabled: false // disables zooming completely
                    },
                },
                theme: {
                    mode: 'dark'
                },

                stroke: {
                    curve: 'smooth',
                    width: 4,
                    colors: ['#020617']
                },
                xaxis: {
                    categories: ["Jan", "Feb", "March", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov",
                        "Dec"
                    ],
                    labels: {
                        style: {
                            colors: '#fff'
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: '#fff'
                        }
                    }
                },
                grid: {
                    borderColor: '#333'
                },
                tooltip: {
                    theme: 'dark'
                }
            };

            new ApexCharts(document.querySelector("#line-chart"), lineChartOptions).render();

            const topCharacters = @json($topCharacters->pluck('name'));
            const topViews = @json($topCharacters->pluck('videos_sum_view'));

            const barChartOptions = {
                series: [{
                    name: "Top Character Views",
                    data: topViews,
                }],
                chart: {
                    type: "bar",
                    height: 240,
                    toolbar: {
                        show: false
                    },
                    background: 'transparent'
                },
                plotOptions: {
                    bar: {
                        borderRadius: 4,
                        columnWidth: '40%'
                    }
                },
                colors: ['#3b82f6'], // Tailwind blue-500
                theme: {
                    mode: 'dark'
                },
                xaxis: {
                    categories: topCharacters,
                    labels: {
                        style: {
                            colors: '#fff'
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: '#fff'
                        }
                    }
                },
                grid: {
                    borderColor: '#333'
                },
                tooltip: {
                    theme: 'dark'
                }
            };

            new ApexCharts(document.querySelector("#bar-chart"), barChartOptions).render();

            // Pie Chart Configuration: Top 3 Videos
            const topVideos = @json($topVideos->pluck('name'));
            const topVideoViews = @json($topVideos->pluck('view'));

            const pieChartOptions = {
                series: topVideoViews,
                chart: {
                    type: "pie",
                    height: 240,
                    background: 'transparent'
                },
                labels: topVideos,
                theme: {
                    mode: 'dark'
                },
                legend: {
                    position: 'bottom',
                    labels: {
                        colors: '#fff'
                    }
                },
                tooltip: {
                    theme: 'dark'
                }
            };

            new ApexCharts(document.querySelector("#pie-chart"), pieChartOptions).render();

            // Donut Chart Configuration: Top 3 Photos
            const topPhotos = @json($topPhotos->map(fn($p) => $p->character->name . ' (' . $p->view . ' views)'));
            const topPhotoViews = @json($topPhotos->pluck('view'));

            const donutChartOptions = {
                series: topPhotoViews,
                chart: {
                    type: "donut",
                    height: 240,
                    background: 'transparent'
                },
                labels: topPhotos,
                theme: {
                    mode: 'dark'
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '70%'
                        }
                    }
                },
                legend: {
                    position: 'bottom',
                    labels: {
                        colors: '#fff'
                    }
                },
                tooltip: {
                    theme: 'dark'
                }
            };

            new ApexCharts(document.querySelector("#donut-chart"), donutChartOptions).render();

        });
    </script>
</x-app-layout>
