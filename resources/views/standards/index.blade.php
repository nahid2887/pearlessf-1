{{-- resources/views/standards/index.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Standards')

@section('admin')
    <section class="content-header">
        <div class="container-fluid">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="card-title">Standard Types</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">×</button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert">×</button>
                </div>
        @endif

        <!-- Standards Cards Grid -->
            <div class="row">
                <!-- Balance Standard Card - Clickable -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <a href="{{ route('standards.balance.index') }}" class="text-decoration-none">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3>Balance Standard</h3>
                                <p>Calibration and verification standards for analytical and precision balances. Used for weight measurement accuracy testing.</p>
                                <p><small>Weights: 1mg - 200g | Class: E1, E2, F1</small></p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-balance-scale"></i>
                            </div>
                            <div class="small-box-footer">
                                Click to view Balance Standards <i class="fas fa-arrow-circle-right"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Dead Weight 200g Standard Card - Clickable -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <a href="{{ route('standards.dead-weight-200g.index') }}" class="text-decoration-none">
                        <div class="small-box" style="background: linear-gradient(135deg, #0284c7, #0f766e) !important; color: #ffffff;">
                            <div class="inner">
                                <h3>Dead Weight 200g Standard</h3>
                                <p>Working and reference standards for dead weights (1mg - 200g, 500g, 1kg - 10kg). High precision calibration data with drift tracking.</p>
                                <p><small>Range: 1mg - 200g (up to 10kg) | Class: E1, E2, F1, F2, M1, M3</small></p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-weight-hanging"></i>
                            </div>
                            <div class="small-box-footer">
                                Click to view Dead Weight 200g Standards <i class="fas fa-arrow-circle-right"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Time Standard Card - Clickable -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <a href="{{ route('standards.time.index') }}" class="text-decoration-none">
                        <div class="small-box bg-teal" style="background-color: #0d9488 !important; color: #ffffff;">
                            <div class="inner">
                                <h3>Time Standard</h3>
                                <p>Calibration standards for digital stopwatches, timers, rotational time counters, and temporal verification devices.</p>
                                <p><small>Resolution: 0.01s | Accuracy: ±0.01s</small></p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-stopwatch"></i>
                            </div>
                            <div class="small-box-footer">
                                Click to view Time Standards <i class="fas fa-arrow-circle-right"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Speed Standard Card - Clickable -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <a href="{{ route('standards.speed.index') }}" class="text-decoration-none">
                        <div class="small-box bg-purple" style="background: linear-gradient(135deg, #6366f1, #4f46e5) !important; color: #ffffff;">
                            <div class="inner">
                                <h3>Speed Standard</h3>
                                <p>Calibration standards for digital tachometers, stroboscopes, rotational speed meters, and RPM calibration devices.</p>
                                <p><small>Resolution: 0.1 RPM | Accuracy: ±0.1 RPM</small></p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-tachometer-alt"></i>
                            </div>
                            <div class="small-box-footer">
                                Click to view Speed Standards <i class="fas fa-arrow-circle-right"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Length / Dimension Standard Card - Clickable -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <a href="{{ route('standards.length.index') }}" class="text-decoration-none">
                        <div class="small-box bg-orange" style="background: linear-gradient(135deg, #ea580c, #c2410c) !important; color: #ffffff;">
                            <div class="inner">
                                <h3>Length Standard</h3>
                                <p>Standards for dimensional calibration including vernier calipers, micrometers, test canisters, and steel ball gauges.</p>
                                <p><small>Resolution: 0.01 mm | Accuracy: ±0.01 mm</small></p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-ruler-combined"></i>
                            </div>
                            <div class="small-box-footer">
                                Click to view Length Standards <i class="fas fa-arrow-circle-right"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Temperature Standard Card - Clickable -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <a href="{{ route('standards.temperature.index') }}" class="text-decoration-none">
                        <div class="small-box bg-danger" style="background: linear-gradient(135deg, #dc2626, #b91c1c) !important; color: #ffffff;">
                            <div class="inner">
                                <h3>Temperature Standard</h3>
                                <p>Standards for temperature calibration including RTD data loggers, reference thermometers, and thermal chamber sensors.</p>
                                <p><small>Range: -40°C to 300°C | Accuracy: ±0.1°C</small></p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-temperature-high"></i>
                            </div>
                            <div class="small-box-footer">
                                Click to view Temperature Standards <i class="fas fa-arrow-circle-right"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Pressure Standard Card - Clickable -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <a href="{{ route('standards.pressure.index') }}" class="text-decoration-none">
                        <div class="small-box bg-success" style="background: linear-gradient(135deg, #059669, #047857) !important; color: #ffffff;">
                            <div class="inner">
                                <h3>Pressure Standard</h3>
                                <p>Standards for pressure calibration including digital pressure gauges, pneumatic testers, and pressure calibrators.</p>
                                <p><small>Range: 0 - 10 bar | Resolution: 0.001 bar</small></p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-tachometer-alt"></i>
                            </div>
                            <div class="small-box-footer">
                                Click to view Pressure Standards <i class="fas fa-arrow-circle-right"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Digital Caliper Standard Card - Clickable -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <a href="{{ route('standards.caliper.index') }}" class="text-decoration-none">
                        <div class="small-box" style="background: linear-gradient(135deg, #0284c7, #0369a1) !important; color: #ffffff;">
                            <div class="inner">
                                <h3>Digital Caliper Standard</h3>
                                <p>Reference master slip gauge sets, accessories, and optical parallels for 100mm, 150mm, 200mm, and 300mm caliper calibration.</p>
                                <p><small>Uncertainty: ±0.57 µm | Accuracy: 0.09 µm</small></p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-ruler-combined"></i>
                            </div>
                            <div class="small-box-footer">
                                Click to view Caliper Standards <i class="fas fa-arrow-circle-right"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- LUX Standard Card - Clickable -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <a href="{{ route('standards.lux.index') }}" class="text-decoration-none">
                        <div class="small-box" style="background: linear-gradient(135deg, #eab308, #ca8a04) !important; color: #ffffff;">
                            <div class="inner">
                                <h3>LUX Standard</h3>
                                <p>Reference digital lux meters, illuminance standard sensors, and calibration lamps for illuminance verification up to 200,000 lux.</p>
                                <p><small>Range: 0 - 200,000 lux | Uncertainty: 6.0%</small></p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-sun"></i>
                            </div>
                            <div class="small-box-footer">
                                Click to view LUX Standards <i class="fas fa-arrow-circle-right"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Sound Standard Card - Clickable -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <a href="{{ route('standards.sound.index') }}" class="text-decoration-none">
                        <div class="small-box" style="background: linear-gradient(135deg, #0284c7, #0369a1) !important; color: #ffffff;">
                            <div class="inner">
                                <h3>Sound Standard</h3>
                                <p>Reference sound level calibrators, acoustic standard sources, and decibel verification devices for 94 dB and 114 dB @ 1 kHz.</p>
                                <p><small>Range: 94 - 114 dB | Uncertainty: ±0.26 dB</small></p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-volume-up"></i>
                            </div>
                            <div class="small-box-footer">
                                Click to view Sound Standards <i class="fas fa-arrow-circle-right"></i>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="row">
                <!-- Tachometer Standard Card - Clickable -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <a href="{{ route('standards.tachometer.index') }}" class="text-decoration-none">
                        <div class="small-box" style="background: linear-gradient(135deg, #7c3aed, #6d28d9) !important; color: #ffffff;">
                            <div class="inner">
                                <h3>Tachometer Standard</h3>
                                <p>Master tacho calibrators, non-contact optical tachometers, and speed standards from 5 to 99,999 rpm with ISO GUM uncertainty budget.</p>
                                <p><small>Range: 5 - 99,999 rpm | Uncertainty: ±0.52 rpm</small></p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-tachometer-alt"></i>
                            </div>
                            <div class="small-box-footer">
                                Click to view Tachometer Standards <i class="fas fa-arrow-circle-right"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Glassware Standard Card - Clickable -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <a href="{{ route('standards.glassware.index') }}" class="text-decoration-none">
                        <div class="small-box" style="background: linear-gradient(135deg, #0f766e, #115e59) !important; color: #ffffff;">
                            <div class="inner">
                                <h3>Glassware Standard</h3>
                                <p>Master analytical balances, RTD temperature sensors, and volumetric measuring standards for ISO 4787:2021 compliance.</p>
                                <p><small>Range: 0 - 6,200 g | Master Balances &amp; RTD Sensors</small></p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-flask"></i>
                            </div>
                            <div class="small-box-footer">
                                Click to view Glassware Standards <i class="fas fa-arrow-circle-right"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Volumetric Flask Standard Card - Clickable -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <a href="{{ route('standards.volumetric_flask.index') }}" class="text-decoration-none">
                        <div class="small-box" style="background: linear-gradient(135deg, #1d4ed8, #1e40af) !important; color: #ffffff;">
                            <div class="inner">
                                <h3>Volumetric Flask Standard</h3>
                                <p>Master analytical weighing balances and RTD temperature sensor standards for one-mark volumetric flasks (50ml - 5000ml) as per ISO 4787:2010.</p>
                                <p><small>Capacity: 50ml - 5000ml | Master Balances &amp; RTD Sensors</small></p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-vial"></i>
                            </div>
                            <div class="small-box-footer">
                                Click to view Volumetric Flask Standards <i class="fas fa-arrow-circle-right"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Angle Standard Card - Clickable -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <a href="{{ route('standards.angle.index') }}" class="text-decoration-none">
                        <div class="small-box" style="background: linear-gradient(135deg, #0891b2, #0e7490) !important; color: #ffffff;">
                            <div class="inner">
                                <h3>Angle Standard</h3>
                                <p>Master digital bevel protractors, angle block gauge sets, and digital angle protractors with high-precision angular standards.</p>
                                <p><small>Range: 0 - 360° | Uncertainty: 0.123" - 2.9"</small></p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-drafting-compass"></i>
                            </div>
                            <div class="small-box-footer">
                                Click to view Angle Standards <i class="fas fa-arrow-circle-right"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Reference and Work ID -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <a href="{{ route('reference-standards.index') }}" class="text-decoration-none">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>Reference & Work Instruction</h3>
                                <p>Calibration and verification reference standards against work instruction number. Used for measurement compliance testing.</p>
                                <p><small>Reference: DKD-R 5-7, IS 10996 | Work Instruction: SP-02, ET-03, TP-08, DM-10</small></p>
                            </div>
                            <div class="icon">
                                <i class="fa-solid fa-book-bookmark"></i>
                            </div>
                            <div class="small-box-footer">
                                Click to view Reference & Work Instruction <i class="fas fa-arrow-circle-right"></i>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <style>
        .small-box {
            border-radius: 12px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
            min-height: 220px;
            position: relative;
        }

        .small-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        a .small-box {
            cursor: pointer;
        }

        a.text-decoration-none:hover {
            text-decoration: none;
        }

        .small-box .inner {
            padding: 15px;
        }

        .small-box h3 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 10px;
            white-space: normal;
            color: white;
        }

        .small-box p {
            font-size: 0.85rem;
            margin-bottom: 8px;
            line-height: 1.4;
            color: rgba(255,255,255,0.9);
        }

        .small-box .icon {
            font-size: 4rem;
            opacity: 0.3;
            position: absolute;
            right: 15px;
            top: 15px;
            color: white;
        }

        .small-box-footer {
            padding: 10px 15px;
            background-color: rgba(0,0,0,0.1);
            font-weight: 500;
            color: white;
            border-radius: 0 0 12px 12px;
        }

        .small-box-footer:hover {
            background-color: rgba(0,0,0,0.2);
        }

        /* Custom colors for different cards */
        .bg-info {
            background: linear-gradient(135deg, #17a2b8, #0f8a9c);
        }
        .bg-warning {
            background: linear-gradient(135deg, #ffc107, #e0a800);
        }
        .bg-success {
            background: linear-gradient(135deg, #28a745, #1e7e34);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .small-box h3 {
                font-size: 1.2rem;
            }
            .small-box p {
                font-size: 0.75rem;
            }
            .small-box .icon {
                font-size: 3rem;
            }
        }
    </style>
@endsection
