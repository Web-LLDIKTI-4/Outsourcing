@props([
    'chartId' => 'lineChart',
    'height' => '350',
    'series' => [],
    'categories' => [],
    'title' => null,
    'subtitle' => null,
    'xaxisTitle' => null,
    'yaxisTitle' => null,
    'colors' => ['#696cff', '#8592a3', '#71dd37', '#ff3e1d'],
    'strokeWidth' => 2,
    'strokeCurve' => 'smooth', // smooth, straight, stepline
    'dataLabelsEnabled' => false,
    'legendPosition' => 'bottom', // top, right, bottom, left
    'gridShow' => true,
    'toolbarShow' => true,
    'zoomEnabled' => true,
    'markers' => false,
    'fill' => false, // Set to true for area chart effect
])

@php
    // Generate unique ID if not provided
    $uniqueId = $chartId . '_' . uniqid();
@endphp

<div>
    <div id="{{ $uniqueId }}" style="width: 100%;"></div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var options = {
            series: @json($series),
            chart: {
                height: {{ $height }},
                type: 'line',
                toolbar: {
                    show: {{ $toolbarShow ? 'true' : 'false' }}
                },
                zoom: {
                    enabled: {{ $zoomEnabled ? 'true' : 'false' }}
                },
                animations: {
                    enabled: true,
                    easing: 'easeinout',
                    speed: 800,
                }
            },
            colors: @json($colors),
            dataLabels: {
                enabled: {{ $dataLabelsEnabled ? 'true' : 'false' }}
            },
            stroke: {
                curve: '{{ $strokeCurve }}',
                width: {{ $strokeWidth }}
            },
            @if($title || $subtitle)
            title: {
                @if($title)
                text: '{{ $title }}',
                @endif
                align: 'left',
                style: {
                    fontSize: '16px',
                    fontWeight: 'bold',
                    color: '#5f6368'
                },
                @if($subtitle)
                subtitle: {
                    text: '{{ $subtitle }}',
                    style: {
                        fontSize: '12px',
                        color: '#8592a3'
                    }
                }
                @endif
            },
            @endif
            grid: {
                show: {{ $gridShow ? 'true' : 'false' }},
                borderColor: '#e7e7e7',
                strokeDashArray: 0,
                position: 'back',
                xaxis: {
                    lines: {
                        show: false
                    }
                },   
                yaxis: {
                    lines: {
                        show: true
                    }
                },
                padding: {
                    top: 0,
                    right: 0,
                    bottom: 0,
                    left: 10
                }
            },
            markers: {
                size: {{ $markers ? 4 : 0 }},
                strokeWidth: 2,
                strokeColors: '#fff',
                hover: {
                    size: 6
                }
            },
            xaxis: {
                categories: @json($categories),
                @if($xaxisTitle)
                title: {
                    text: '{{ $xaxisTitle }}',
                    style: {
                        fontSize: '12px',
                        fontWeight: 600,
                        color: '#5f6368'
                    }
                },
                @endif
                labels: {
                    rotate: -45,
                    rotateAlways: false,
                    style: {
                        fontSize: '11px',
                        colors: '#5f6368'
                    }
                }
            },
            yaxis: {
                @if($yaxisTitle)
                title: {
                    text: '{{ $yaxisTitle }}',
                    style: {
                        fontSize: '12px',
                        fontWeight: 600,
                        color: '#5f6368'
                    }
                },
                @endif
                labels: {
                    style: {
                        fontSize: '11px',
                        colors: '#5f6368'
                    },
                    formatter: function (value) {
                        return Math.round(value);
                    }
                }
            },
            legend: {
                position: '{{ $legendPosition }}',
                horizontalAlign: 'center',
                fontSize: '12px',
                fontWeight: 500,
                offsetY: {{ $legendPosition == 'bottom' ? 10 : 0 }},
                markers: {
                    width: 12,
                    height: 12,
                    radius: 2
                }
            },
            tooltip: {
                enabled: true,
                shared: true,
                intersect: false,
                y: {
                    formatter: function (value) {
                        return value;
                    }
                }
            },
            @if($fill)
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.7,
                    opacityTo: 0.3,
                    stops: [0, 90, 100]
                }
            },
            @endif
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        height: 300
                    },
                    legend: {
                        position: 'bottom',
                        offsetY: 5
                    },
                    xaxis: {
                        labels: {
                            rotate: -45,
                            style: {
                                fontSize: '9px'
                            }
                        }
                    }
                }
            }]
        };

        var chart = new ApexCharts(document.querySelector("#{{ $uniqueId }}"), options);
        chart.render();

        // Store chart instance for dynamic updates
        window['{{ $uniqueId }}_instance'] = chart;
    });
</script>
@endpush
