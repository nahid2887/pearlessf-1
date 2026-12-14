{{-- resources/views/certificates/home.blade.php --}}
@extends('admin.admin_dashboard')
@section('title', 'Add Calibration Certificate | Hub')

@section('admin')
    <style>
        .cert-hub-header {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            border-radius: 12px;
            color: #ffffff;
            padding: 26px 30px;
            margin-bottom: 25px;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.18);
        }
        .cert-type-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            transition: all 0.25s ease-in-out;
            display: flex;
            flex-direction: column;
            height: 100%;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0,0,0,0.04);
        }
        .cert-type-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.09);
            border-color: #93c5fd;
        }
        .cert-card-icon-wrap {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
        }
        .cert-feature-pill {
            display: inline-block;
            background: #f1f5f9;
            color: #475569;
            border-radius: 20px;
            font-size: 11.5px;
            padding: 3px 10px;
            margin: 2px 3px 2px 0;
            font-weight: 500;
        }
        .stat-mini-box {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(4px);
            border-radius: 10px;
            padding: 10px 16px;
        }
        .cert-desc {
            min-height: 58px;
        }
        .header-search-wrap input:focus {
            background: #ffffff !important;
            box-shadow: 0 0 0 3px rgba(255,255,255,0.4) !important;
            outline: none;
        }
    </style>

    <div class="content-header pt-3 pb-2">
        <div class="container-fluid">
            <!-- Hero Banner -->
            <div class="cert-hub-header d-flex justify-content-between align-items-center flex-wrap">
                <div class="mb-2 mb-lg-0 mr-lg-3">
                    <div class="d-flex align-items-center mb-1">
                        <i class="fas fa-certificate text-warning mr-2" style="font-size: 24px;"></i>
                        <h2 class="font-weight-bold mb-0" style="font-size: 24px; letter-spacing: -0.3px;">Add Calibration Certificate</h2>
                    </div>
                    <p class="text-white-50 mb-0" style="font-size: 13.5px;">
                        Select a certificate type below to open its dedicated calibration form and generate compliant certificates.
                    </p>
                </div>

                <div class="d-flex align-items-center mt-3 mt-lg-0 flex-wrap w-100 w-lg-auto" style="gap: 10px;">
                    <!-- Search Option -->
                    <div class="header-search-wrap position-relative flex-grow-1" style="min-width: 0; max-width: 320px;">
                        <i class="fas fa-search position-absolute text-muted" style="left: 14px; top: 50%; transform: translateY(-50%); font-size: 13px; pointer-events: none;"></i>
                        <input type="text" id="certSearchInput" class="form-control form-control-md" placeholder="Search certificate type..." style="border-radius: 25px; padding-left: 36px; padding-right: 32px; background: rgba(255, 255, 255, 0.95); border: 1px solid rgba(255, 255, 255, 0.5); font-size: 13.5px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); height: 42px;">
                        <button type="button" id="clearCertSearch" class="btn btn-link btn-sm position-absolute text-muted p-0" style="right: 12px; top: 50%; transform: translateY(-50%); display: none; text-decoration: none;">
                            <i class="fas fa-times-circle"></i>
                        </button>
                    </div>

                    <!-- Total Certificates Stat Box -->
                    <div class="stat-mini-box d-none d-sm-block text-center">
                        <span class="d-block font-weight-bold" style="font-size: 17px; line-height: 1.1;">{{ number_format($totalCertificates ?? 0) }}</span>
                        <span class="small text-white-50" style="font-size: 11px;">Total Certificates</span>
                    </div>

                    <!-- Manage All Certificates Button -->
                    <a href="{{ route('certificates.index') }}" class="btn btn-light btn-md font-weight-bold text-primary shadow-sm px-3" style="height: 42px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px;">
                        <i class="fas fa-list-check mr-1"></i> Manage All Certificates
                    </a>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <!-- No results message -->
            <div id="noResultsMsg" class="alert alert-light text-center py-4 shadow-sm border mb-4" style="display: none; border-radius: 12px;">
                <i class="fas fa-search text-muted mr-1" style="font-size: 20px;"></i>
                <span class="font-weight-bold text-dark ml-2">No certificate types found matching your search.</span>
            </div>

            <!-- Certificate Cards Grid -->
            <div class="row" id="certCardsContainer">

                <!-- 1. Balance Calibration Certificate -->
                <div class="col-lg-4 col-md-6 mb-4 cert-card-col" data-keywords="balance electronic analytical precision weight mass linearity repeatability eccentricity">
                    <div class="cert-type-card">
                        <div class="p-4 flex-grow-1 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="cert-card-icon-wrap" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #1d4ed8;">
                                    <i class="fas fa-balance-scale"></i>
                                </div>
                                <span class="badge badge-primary px-2 py-1" style="font-size: 11px;">Weight &amp; Mass</span>
                            </div>
                            <h4 class="font-weight-bold text-dark mb-1" style="font-size: 17px;">
                                Balance Certificate
                            </h4>
                            <p class="text-muted small mb-3 cert-desc" style="line-height: 1.45;">
                                Electronic, analytical, and precision industrial balances with automatic linearity, repeatability, and eccentricity uncertainty calculations.
                            </p>
                            <div class="mb-4">
                                <span class="cert-feature-pill"><i class="fas fa-check text-primary mr-1"></i>Repeatability (50% &amp; 100%)</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-primary mr-1"></i>Linearity Mass</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-primary mr-1"></i>Eccentricity</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-primary mr-1"></i>Uncertainty Budget</span>
                            </div>
                            <div class="mt-auto">
                                <a href="{{ route('certificates.create') }}" class="btn btn-primary btn-block font-weight-bold py-2 shadow-sm">
                                    <i class="fas fa-plus mr-1"></i> Create Balance Certificate
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Dead Weight 200g Calibration Certificate -->
                <div class="col-lg-4 col-md-6 mb-4 cert-card-col" data-keywords="dead weight 200g mass calibration stainless steel abba substitution conventional mass air density standard weights oiml f1 f2 e2">
                    <div class="cert-type-card">
                        <div class="p-4 flex-grow-1 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="cert-card-icon-wrap" style="background: linear-gradient(135deg, #ede9fe, #ddd6fe); color: #6d28d9;">
                                    <i class="fas fa-weight-hanging"></i>
                                </div>
                                <span class="badge badge-primary px-2 py-1" style="background-color: #7c3aed; font-size: 11px;">Mass &amp; Weights</span>
                            </div>
                            <h4 class="font-weight-bold text-dark mb-1" style="font-size: 17px;">
                                Dead Weight 200g Certificate
                            </h4>
                            <p class="text-muted small mb-3 cert-desc" style="line-height: 1.45;">
                                Standard dead weight calibration up to 200g using ABBA substitution comparison, air buoyancy corrections, and full GUM uncertainty budget.
                            </p>
                            <div class="mb-4">
                                <span class="cert-feature-pill"><i class="fas fa-check text-purple mr-1"></i>A-B-B-A Substitution (3 Runs)</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-purple mr-1"></i>Moist Air Density &amp; Buoyancy</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-purple mr-1"></i>Conventional Mass (g)</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-purple mr-1"></i>CMC &amp; Expanded Uncertainty (k=2)</span>
                            </div>
                            <div class="mt-auto">
                                <a href="{{ route('certificates.dead_weight_200g.create') }}" class="btn btn-block font-weight-bold py-2 shadow-sm text-white" style="background: #7c3aed; border-color: #7c3aed;">
                                    <i class="fas fa-plus mr-1"></i> Create Dead Weight Cert
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Speed-Time-Length-Temperature -->
                <div class="col-lg-4 col-md-6 mb-4 cert-card-col" data-keywords="speed time length temperature rotawash gyrowash rpm duration distance centifuge washing">
                    <div class="cert-type-card">
                        <div class="p-4 flex-grow-1 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="cert-card-icon-wrap" style="background: linear-gradient(135deg, #ccfbf1, #99f6e4); color: #0f766e;">
                                    <i class="fas fa-tachometer-alt"></i>
                                </div>
                                <span class="badge badge-info px-2 py-1" style="font-size: 11px;">Speed-Time-Length-Temp</span>
                            </div>
                            <h4 class="font-weight-bold text-dark mb-1" style="font-size: 17px;">
                                Speed-Time-Length-Temperature
                            </h4>
                            <p class="text-muted small mb-3 cert-desc" style="line-height: 1.45;">
                                Gyrowash, Rotawash, centrifuges, washing testers, and multi-parameter instruments requiring combined Speed (RPM), Time, Temperature, and Length.
                            </p>
                            <div class="mb-4">
                                <span class="cert-feature-pill"><i class="fas fa-check text-teal mr-1"></i>Speed (r/min)</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-teal mr-1"></i>Time Duration</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-teal mr-1"></i>Length / Dimension</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-teal mr-1"></i>Temperature (°C)</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-teal mr-1"></i>Live ISO Uncertainty</span>
                            </div>
                            <div class="mt-auto">
                                <a href="{{ route('speedtimetemplength.index') }}" class="btn btn-info text-white btn-block font-weight-bold py-2 shadow-sm" style="background: #0d9488; border-color: #0d9488;">
                                    <i class="fas fa-plus mr-1"></i> Create Speed-Time-Temp-Length Cert
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Speed-Time-Temp-Vol-Pressure -->
                <div class="col-lg-4 col-md-6 mb-4 cert-card-col" data-keywords="speed time temp volume pressure bar psi hydraulic pneumatic rpm apparatus">
                    <div class="cert-type-card">
                        <div class="p-4 flex-grow-1 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="cert-card-icon-wrap" style="background: linear-gradient(135deg, #ffedd5, #fed7aa); color: #c2410c;">
                                    <i class="fas fa-gauge-high"></i>
                                </div>
                                <span class="badge badge-warning px-2 py-1" style="font-size: 11px;">Speed-Time-Temp-Vol-Pressure</span>
                            </div>
                            <h4 class="font-weight-bold text-dark mb-1" style="font-size: 17px;">
                                Speed-Time-Temp-Vol-Pressure
                            </h4>
                            <p class="text-muted small mb-3 cert-desc" style="line-height: 1.45;">
                                Multi-parameter calibration for complex testing apparatus requiring Speed (RPM), Time duration, Temperature (°C), Volume (ml), and Pressure.
                            </p>
                            <div class="mb-4">
                                <span class="cert-feature-pill"><i class="fas fa-check text-orange mr-1"></i>Speed (r/min)</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-orange mr-1"></i>Time Duration</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-orange mr-1"></i>Temperature (°C)</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-orange mr-1"></i>Volume (ml)</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-orange mr-1"></i>Pressure (bar/psi)</span>
                            </div>
                            <div class="mt-auto">
                                <a href="{{ route('pressuretimelength.index') }}" class="btn btn-warning text-white btn-block font-weight-bold py-2 shadow-sm" style="background: #f97316; border-color: #f97316; color: #ffffff !important;">
                                    <i class="fas fa-plus mr-1"></i> Create Speed-Temp-Pressure Cert
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4. Oven Calibration Certificate -->
                <div class="col-lg-4 col-md-6 mb-4 cert-card-col" data-keywords="oven thermal chamber drying heating curing temperature uniformity dkd-r">
                    <div class="cert-type-card">
                        <div class="p-4 flex-grow-1 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="cert-card-icon-wrap" style="background: linear-gradient(135deg, #fee2e2, #fecaca); color: #b91c1c;">
                                    <i class="fas fa-temperature-high"></i>
                                </div>
                                <span class="badge badge-danger px-2 py-1" style="font-size: 11px;">Thermal Chamber</span>
                            </div>
                            <h4 class="font-weight-bold text-dark mb-1" style="font-size: 17px;">
                                Oven Calibration Certificate
                            </h4>
                            <p class="text-muted small mb-3 cert-desc" style="line-height: 1.45;">
                                Laboratory drying ovens, high-temperature conditioning chambers, curing ovens, and heating apparatus with multi-point uniformity analysis.
                            </p>
                            <div class="mb-4">
                                <span class="cert-feature-pill"><i class="fas fa-check text-danger mr-1"></i>Multi-Temperature Points</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-danger mr-1"></i>Stability &amp; Homogeneity</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-danger mr-1"></i>DKD-R / ISO Traceable</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-danger mr-1"></i>Timer Verification</span>
                            </div>
                            <div class="mt-auto">
                                <a href="{{ route('oven.index') }}" class="btn btn-danger btn-block font-weight-bold py-2 shadow-sm" style="background: #dc2626; border-color: #dc2626;">
                                    <i class="fas fa-plus mr-1"></i> Create Oven Certificate
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 5. Incubator Calibration Certificate -->
                <div class="col-lg-4 col-md-6 mb-4 cert-card-col" data-keywords="incubator bio medical microbiological biochemical co2 refrigerated temperature time">
                    <div class="cert-type-card">
                        <div class="p-4 flex-grow-1 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="cert-card-icon-wrap" style="background: linear-gradient(135deg, #dcfce7, #bbf7d0); color: #15803d;">
                                    <i class="fas fa-shield-virus"></i>
                                </div>
                                <span class="badge badge-success px-2 py-1" style="font-size: 11px;">Bio &amp; Medical</span>
                            </div>
                            <h4 class="font-weight-bold text-dark mb-1" style="font-size: 17px;">
                                Incubator Calibration Certificate
                            </h4>
                            <p class="text-muted small mb-3 cert-desc" style="line-height: 1.45;">
                                Precision microbiological, biochemical, CO2, and refrigerated incubators calibrated with ultra-fine least count and standard sensors.
                            </p>
                            <div class="mb-4">
                                <span class="cert-feature-pill"><i class="fas fa-check text-success mr-1"></i>Precision Temperature (0.1 °C)</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-success mr-1"></i>Incubation Time Logs</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-success mr-1"></i>Customer Annotations</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-success mr-1"></i>Standard Traceability</span>
                            </div>
                            <div class="mt-auto">
                                <a href="{{ route('oven.incubator') }}" class="btn btn-success btn-block font-weight-bold py-2 shadow-sm" style="background: #16a34a; border-color: #16a34a;">
                                    <i class="fas fa-plus mr-1"></i> Create Incubator Certificate
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 6. Digital Caliper Calibration Certificate -->
                <div class="col-lg-4 col-md-6 mb-4 cert-card-col" data-keywords="caliper digital vernier digimatic dimensional jaws parallelism slip gauge mm 100mm 150mm 200mm 300mm">
                    <div class="cert-type-card">
                        <div class="p-4 flex-grow-1 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="cert-card-icon-wrap" style="background: linear-gradient(135deg, #e0f2fe, #bae6fd); color: #0284c7;">
                                    <i class="fas fa-ruler-combined"></i>
                                </div>
                                <span class="badge badge-primary px-2 py-1" style="font-size: 11px;">Dimensional</span>
                            </div>
                            <h4 class="font-weight-bold text-dark mb-1" style="font-size: 17px;">
                                Digital Caliper Certificate
                            </h4>
                            <p class="text-muted small mb-3 cert-desc" style="line-height: 1.45;">
                                Digimatic &amp; Vernier calipers (100mm, 150mm, 200mm, 300mm) with complete GUM Uncertainty budget, parallelism tests, and external/internal jaws.
                            </p>
                            <div class="mb-4">
                                <span class="cert-feature-pill"><i class="fas fa-check text-primary mr-1"></i>External &amp; Internal Jaws</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-primary mr-1"></i>Parallelism &amp; Flatness</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-primary mr-1"></i>GUM / BAB Uncertainty (µm)</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-primary mr-1"></i>Slip Gauge Traceability</span>
                            </div>
                            <div class="mt-auto">
                                <a href="{{ route('caliper.index') }}" class="btn btn-primary btn-block font-weight-bold py-2 shadow-sm" style="background: #0284c7; border-color: #0284c7;">
                                    <i class="fas fa-plus mr-1"></i> Create Caliper Certificate
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 7. Digital Lux Meter Calibration Certificate -->
                <div class="col-lg-4 col-md-6 mb-4 cert-card-col" data-keywords="lux meter photometer illuminance light lux 200000 fluke 941 chamber uniformity stability">
                    <div class="cert-type-card">
                        <div class="p-4 flex-grow-1 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="cert-card-icon-wrap" style="background: linear-gradient(135deg, #fef9c3, #fef08a); color: #ca8a04;">
                                    <i class="fas fa-sun"></i>
                                </div>
                                <span class="badge badge-warning px-2 py-1 text-dark" style="font-size: 11px;">Illuminance</span>
                            </div>
                            <h4 class="font-weight-bold text-dark mb-1" style="font-size: 17px;">
                                Digital Lux Meter Certificate
                            </h4>
                            <p class="text-muted small mb-3 cert-desc" style="line-height: 1.45;">
                                Digital Lux meters &amp; Photometers across 0 to 200,000 lux with complete BAB / ISO GUM Uncertainty budget, 3-run averaging, and chamber stability.
                            </p>
                            <div class="mb-4">
                                <span class="cert-feature-pill"><i class="fas fa-check text-warning mr-1"></i>Multi-Range: 0 to 200,000 lux</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-warning mr-1"></i>Type A &amp; Type B Uncertainty</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-warning mr-1"></i>Chamber Uniformity &amp; Stability</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-warning mr-1"></i>G&amp;B / NABL Traceability</span>
                            </div>
                            <div class="mt-auto">
                                <a href="{{ route('lux.index') }}" class="btn btn-warning text-dark btn-block font-weight-bold py-2 shadow-sm" style="background: #eab308; border-color: #eab308;">
                                    <i class="fas fa-plus mr-1"></i> Create Lux Certificate
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 8. Sound Level Meter Calibration Certificate -->
                <div class="col-lg-4 col-md-6 mb-4 cert-card-col" data-keywords="sound level meter decibel db acoustic 94db 114db noise calibrator sound">
                    <div class="cert-type-card">
                        <div class="p-4 flex-grow-1 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="cert-card-icon-wrap" style="background: linear-gradient(135deg, #e0f2fe, #bae6fd); color: #0284c7;">
                                    <i class="fas fa-volume-up"></i>
                                </div>
                                <span class="badge badge-info px-2 py-1" style="font-size: 11px;">Acoustics &amp; Sound</span>
                            </div>
                            <h4 class="font-weight-bold text-dark mb-1" style="font-size: 17px;">
                                Sound Level Meter Certificate
                            </h4>
                            <p class="text-muted small mb-3 cert-desc" style="line-height: 1.45;">
                                Sound Level Meters &amp; Decibel meters at 94 dB &amp; 114 dB @ 1 kHz with complete BAB / ISO GUM Uncertainty budget, 3-run averaging, and Master Calibrator traceability.
                            </p>
                            <div class="mb-4">
                                <span class="cert-feature-pill"><i class="fas fa-check text-info mr-1"></i>Settings: 94 dB &amp; 114 dB @ 1 kHz</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-info mr-1"></i>'A' Weighting &amp; Least Count 0.1 dB</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-info mr-1"></i>BAB / ISO GUM Uncertainty Budget</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-info mr-1"></i>Calibrator Master Traceability</span>
                            </div>
                            <div class="mt-auto">
                                <a href="{{ route('sound.index') }}" class="btn btn-info btn-block font-weight-bold py-2 shadow-sm" style="background: #0284c7; border-color: #0284c7;">
                                    <i class="fas fa-plus mr-1"></i> Create Sound Certificate
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 9. Digital Tachometer Calibration Certificate -->
                <div class="col-lg-4 col-md-6 mb-4 cert-card-col" data-keywords="tachometer tacho rpm speed non contact contact rotation velocity optical digital stroboscope">
                    <div class="cert-type-card">
                        <div class="p-4 flex-grow-1 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="cert-card-icon-wrap" style="background: linear-gradient(135deg, #ede9fe, #ddd6fe); color: #7c3aed;">
                                    <i class="fas fa-tachometer-alt"></i>
                                </div>
                                <span class="badge badge-purple px-2 py-1" style="font-size: 11px; background-color: #7c3aed; color: white;">Speed &amp; RPM</span>
                            </div>
                            <h4 class="font-weight-bold text-dark mb-1" style="font-size: 17px;">
                                Tachometer Calibration Certificate
                            </h4>
                            <p class="text-muted small mb-3 cert-desc" style="line-height: 1.45;">
                                Digital Non-Contact &amp; Contact Tachometers from 5 to 99,999 rpm with ISO GUM Uncertainty budget, 3-reading averaging, and Welch-Satterthwaite degrees of freedom.
                            </p>
                            <div class="mb-4">
                                <span class="cert-feature-pill"><i class="fas fa-check text-purple mr-1"></i>Range: 5 to 99,999 rpm</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-purple mr-1"></i>Non-Contact &amp; Contact Modes</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-purple mr-1"></i>Type A &amp; Type B (u1-u4) Budget</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-purple mr-1"></i>Transcal Master Traceability</span>
                            </div>
                            <div class="mt-auto">
                                <a href="{{ route('tachometer.index') }}" class="btn btn-primary btn-block font-weight-bold py-2 shadow-sm" style="background: #7c3aed; border-color: #7c3aed;">
                                    <i class="fas fa-plus mr-1"></i> Create Tachometer Certificate
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 10. Glass wear - Measuring Cylinder for All range -->
                <div class="col-lg-4 col-md-6 mb-4 cert-card-col" data-keywords="glassware measuring cylinder volume flask beaker pipette pyrex borosilicate 1ml 10ml 25ml 100ml 200ml 500ml 1000ml 5000ml z-factor iso 4787">
                    <div class="cert-type-card">
                        <div class="p-4 flex-grow-1 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="cert-card-icon-wrap" style="background: linear-gradient(135deg, #ccfbf1, #99f6e4); color: #0f766e;">
                                    <i class="fas fa-flask"></i>
                                </div>
                                <span class="badge badge-teal px-2 py-1 text-white" style="font-size: 11px; background-color: #0f766e;">Volume &amp; Glassware</span>
                            </div>
                            <h4 class="font-weight-bold text-dark mb-1" style="font-size: 17px;">
                                Glass wear - Measuring Cylinder (All Ranges)
                            </h4>
                            <p class="text-muted small mb-3 cert-desc" style="line-height: 1.45;">
                                Volumetric measuring cylinders across all ranges (1ml to 5000ml) with gravimetric ISO 4787:2021 Z-Factor calculations, Tanaka water density, and ISO GUM Uncertainty.
                            </p>
                            <div class="mb-4">
                                <span class="cert-feature-pill"><i class="fas fa-check text-teal mr-1"></i>All Ranges (1 ml to 5000 ml)</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-teal mr-1"></i>Gravimetric Z-Factor Engine</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-teal mr-1"></i>Tanaka &amp; CIPM Densities</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-teal mr-1"></i>Master Balance &amp; RTD Traceability</span>
                            </div>
                            <div class="mt-auto">
                                <a href="{{ route('glassware.index') }}" class="btn btn-teal btn-block font-weight-bold py-2 shadow-sm text-white" style="background: #0f766e; border-color: #0f766e;">
                                    <i class="fas fa-plus mr-1"></i> Create Glassware Certificate
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 11. Volumetric Flask Calibration Certificate -->
                <div class="col-lg-4 col-md-6 mb-4 cert-card-col" data-keywords="volumetric flask volume glassware pyrex borosilicate 50ml 100ml 500ml 1000ml 5000ml z-factor iso 4787 is 915 weighing balance rtd">
                    <div class="cert-type-card">
                        <div class="p-4 flex-grow-1 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="cert-card-icon-wrap" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #1d4ed8;">
                                    <i class="fas fa-vial"></i>
                                </div>
                                <span class="badge badge-primary px-2 py-1 text-white" style="font-size: 11px; background-color: #1d4ed8;">Volume &amp; Flasks</span>
                            </div>
                            <h4 class="font-weight-bold text-dark mb-1" style="font-size: 17px;">
                                Volumetric Flask Calibration
                            </h4>
                            <p class="text-muted small mb-3 cert-desc" style="line-height: 1.45;">
                                One-mark volumetric flasks (50ml, 100ml, 500ml, 1000ml, 5000ml) with gravimetric ISO 4787 Z-Factor corrections, Tanaka water density, and ISO GUM Uncertainty budget.
                            </p>
                            <div class="mb-4">
                                <span class="cert-feature-pill"><i class="fas fa-check text-primary mr-1"></i>Capacities: 50ml to 5000ml</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-primary mr-1"></i>ISO 4787:2010 (E) / VM-02</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-primary mr-1"></i>Full BAB Uncertainty (u1-u7)</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-primary mr-1"></i>Master Balance &amp; RTD Sync</span>
                            </div>
                            <div class="mt-auto">
                                <a href="{{ route('volumetric_flask.index') }}" class="btn btn-primary btn-block font-weight-bold py-2 shadow-sm" style="background: #1d4ed8; border-color: #1d4ed8;">
                                    <i class="fas fa-plus mr-1"></i> Create Volumetric Flask Cert
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 12. Digital Angle Protractor / Bevel Protractor Certificate -->
                <div class="col-lg-4 col-md-6 mb-4 cert-card-col" data-keywords="angle protractor bevel protractor angle block gauge digital angle insize dxl360s degree 0 to 90 0 to 360 dm-11 is 4239 pcsl_dm_06 pcsl_dm_23">
                    <div class="cert-type-card">
                        <div class="p-4 flex-grow-1 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="cert-card-icon-wrap" style="background: linear-gradient(135deg, #cffafe, #a5f3fc); color: #0891b2;">
                                    <i class="fas fa-drafting-compass"></i>
                                </div>
                                <span class="badge badge-info px-2 py-1 text-white" style="font-size: 11px; background-color: #0891b2;">Dimensional &amp; Angle</span>
                            </div>
                            <h4 class="font-weight-bold text-dark mb-1" style="font-size: 17px;">
                                Angle Calibration Certificate
                            </h4>
                            <p class="text-muted small mb-3 cert-desc" style="line-height: 1.45;">
                                Digital angle protractors, bevel protractors &amp; angle block gauges (0 to 90°, 0 to 360°) as per IS: 4239 :2023 with complete ISO GUM Uncertainty budget in arcminutes.
                            </p>
                            <div class="mb-4">
                                <span class="cert-feature-pill"><i class="fas fa-check text-info mr-1"></i>Range: 0 to 90° &amp; 0 to 360°</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-info mr-1"></i>IS: 4239 :2023 / WI-DM-11</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-info mr-1"></i>GUM Uncertainty (± 2.4 min)</span>
                                <span class="cert-feature-pill"><i class="fas fa-check text-info mr-1"></i>Master Standards Traceability</span>
                            </div>
                            <div class="mt-auto">
                                <a href="{{ route('angle.index') }}" class="btn btn-info btn-block font-weight-bold py-2 shadow-sm text-white" style="background: #0891b2; border-color: #0891b2;">
                                    <i class="fas fa-plus mr-1"></i> Create Angle Certificate
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Recently Added Certificates Table -->
            @if(isset($recentCertificates) && count($recentCertificates) > 0)
                <div class="card mt-2 mb-4 shadow-sm border" style="border-radius: 12px; overflow: hidden;">
                    <div class="card-header bg-light py-3 d-flex justify-content-between align-items-center flex-wrap" style="gap: 8px;">
                        <div class="font-weight-bold text-dark" style="font-size: 15px;">
                            <i class="fas fa-clock-rotate-left text-secondary mr-2"></i> Recently Generated Certificates
                        </div>
                        <a href="{{ route('certificates.index') }}" class="btn btn-sm btn-outline-primary font-weight-bold">
                            View All <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <!-- Desktop Table View -->
                        <div class="table-responsive d-none d-md-block">
                            <table class="table table-hover table-striped mb-0" style="font-size: 13px;">
                                <thead class="thead-light">
                                <tr>
                                    <th>Certificate No.</th>
                                    <th>Equipment / Model</th>
                                    <th>Company / Client</th>
                                    <th>Issue Date</th>
                                    <th>Status</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($recentCertificates as $cert)
                                    <tr>
                                        <td>
                                            <a href="{{ route('certificates.show', $cert->id) }}" class="font-weight-bold text-primary">
                                                {{ $cert->certificate_number }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge badge-light border text-dark font-weight-600">
                                                {{ $cert->equipment_description ?? 'Equipment' }}
                                            </span>
                                            @if($cert->model_no)
                                                <small class="text-muted ml-1">({{ $cert->model_no }})</small>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $cert->company->name ?? ($cert->customer_name ?? '—') }}
                                        </td>
                                        <td>
                                            {{ $cert->issue_date ? date('d-M-Y', strtotime($cert->issue_date)) : ($cert->certificate_date ? date('d-M-Y', strtotime($cert->certificate_date)) : '—') }}
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ $cert->status == 'approved' ? 'success' : ($cert->status == 'issued' ? 'info' : 'secondary') }}">
                                                {{ ucfirst($cert->status ?? 'Draft') }}
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('certificates.show', $cert->id) }}" class="btn btn-outline-info" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('certificates.download', $cert->id) }}?inline=1" target="_blank" class="btn btn-outline-danger" title="PDF Preview">
                                                    <i class="fas fa-file-pdf"></i>
                                                </a>
                                                <a href="{{ route('certificates.edit', $cert->id) }}" class="btn btn-outline-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Mobile Card View -->
                        <div class="d-md-none mobile-card-list p-2">
                            @foreach($recentCertificates as $cert)
                                <div class="mobile-record-card">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div style="min-width: 0;">
                                            <a href="{{ route('certificates.show', $cert->id) }}" class="font-weight-bold text-primary d-block" style="font-size: 14.5px;">
                                                {{ $cert->certificate_number }}
                                            </a>
                                            <span class="badge badge-light border text-dark mt-1" style="font-size: 11px;">
                                                {{ $cert->equipment_description ?? 'Equipment' }}
                                            </span>
                                            @if($cert->model_no)
                                                <small class="text-muted d-block mt-1">Model: {{ $cert->model_no }}</small>
                                            @endif
                                        </div>
                                        <span class="badge badge-{{ $cert->status == 'approved' ? 'success' : ($cert->status == 'issued' ? 'info' : 'secondary') }} px-2 py-1 ml-2">
                                            {{ ucfirst($cert->status ?? 'Draft') }}
                                        </span>
                                    </div>
                                    <div class="text-dark font-weight-bold small mb-1">
                                        <i class="fas fa-building text-muted mr-1"></i> {{ $cert->company->name ?? ($cert->customer_name ?? '—') }}
                                    </div>
                                    <div class="text-muted small mb-2">
                                        <i class="far fa-calendar-alt mr-1"></i>
                                        {{ $cert->issue_date ? date('d-M-Y', strtotime($cert->issue_date)) : ($cert->certificate_date ? date('d-M-Y', strtotime($cert->certificate_date)) : '—') }}
                                    </div>
                                    <div class="d-flex flex-wrap" style="gap: 6px;">
                                        <a href="{{ route('certificates.show', $cert->id) }}" class="btn btn-sm btn-outline-info flex-fill">
                                            <i class="fas fa-eye mr-1"></i> View
                                        </a>
                                        <a href="{{ route('certificates.download', $cert->id) }}?inline=1" target="_blank" class="btn btn-sm btn-outline-danger flex-fill">
                                            <i class="fas fa-file-pdf mr-1"></i> PDF
                                        </a>
                                        <a href="{{ route('certificates.edit', $cert->id) }}" class="btn btn-sm btn-outline-warning flex-fill">
                                            <i class="fas fa-edit mr-1"></i> Edit
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </section>

    @push('scripts')
        <script>
            $(function() {
                const searchInput = $('#certSearchInput');
                const clearBtn = $('#clearCertSearch');
                const cards = $('.cert-card-col');
                const noResults = $('#noResultsMsg');

                searchInput.on('input', function() {
                    const query = $(this).val().toLowerCase().trim();

                    if (query.length > 0) {
                        clearBtn.show();
                    } else {
                        clearBtn.hide();
                    }

                    let visibleCount = 0;
                    cards.each(function() {
                        const card = $(this);
                        const title = card.find('h4').text().toLowerCase();
                        const desc = card.find('.cert-desc').text().toLowerCase();
                        const keywords = (card.data('keywords') || '').toLowerCase();
                        const pills = card.find('.cert-feature-pill').text().toLowerCase();

                        if (title.includes(query) || desc.includes(query) || keywords.includes(query) || pills.includes(query)) {
                            card.fadeIn(150);
                            visibleCount++;
                        } else {
                            card.fadeOut(150);
                        }
                    });

                    if (visibleCount === 0) {
                        noResults.fadeIn(200);
                    } else {
                        noResults.hide();
                    }
                });

                clearBtn.on('click', function() {
                    searchInput.val('').trigger('input').focus();
                });
            });
        </script>
    @endpush
@endsection
