@extends('layouts.dashboard')

@section('title', $question->title . ' — Analytics')
@section('page-title', $question->title . ' — Analytics')

@section('content')

<div class="row g-3">
    <!-- Average Rating -->
    <div class="col-md-4">
        <div class="ft-card text-center">
            <div class="text-muted small">Average Rating</div>
            <div class="display-5 fw-bold">
                {{ $averageRating }} / 5
            </div>
        </div>
    </div>

    <!-- NPS Score -->
    <div class="col-md-4">
        <div class="ft-card text-center">
            <div class="text-muted small">NPS Score</div>
            <div class="display-5 fw-bold">
                {{ $npsScore }}
            </div>
        </div>
    </div>

    <!-- Responses Count -->
    <div class="col-md-4">
        <div class="ft-card text-center">
            <div class="text-muted small">Total Responses</div>
            <div class="display-5 fw-bold">
                {{ $totalResponses }}
            </div>
        </div>
    </div>
</div>

<!-- Rating Overview Chart -->
<div class="ft-card mt-4">
    <h6 class="mb-3">Rating Overview</h6>
    <canvas id="ratingChart" height="140"></canvas>
</div>

<!-- NPS Breakdown -->
<div class="ft-card mt-4 mb-4">
    <h6 class="mb-3">NPS Breakdown</h6>
    <canvas id="npsChart" height="140"></canvas>
</div>

@endsection


{{-- Scripts for Charts --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // ------------------------
    // Rating Distribution
    // ------------------------
    const ratingData = @json($ratingDistribution);

    new Chart(document.getElementById("ratingChart"), {
        type: "bar",
        data: {
            labels: Object.keys(ratingData),
            datasets: [{
                label: "Ratings Count",
                data: Object.values(ratingData),
                backgroundColor: "rgba(13, 110, 253, 0.4)",
                borderColor: "rgba(13, 110, 253, 1)",
                borderWidth: 1,
                borderRadius: 4
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // ------------------------
    // NPS Breakdown
    // ------------------------
    const npsData = @json($npsBreakdown);

    new Chart(document.getElementById("npsChart"), {
        type: "doughnut",
        data: {
            labels: ["Detractors (0-6)", "Passives (7-8)", "Promoters (9-10)"],
            datasets: [{
                data: [
                    npsData.detractors,
                    npsData.passives,
                    npsData.promoters
                ],
                backgroundColor: [
                    "rgba(255, 99, 132, 0.6)",   // red
                    "rgba(255, 205, 86, 0.6)",   // yellow
                    "rgba(75, 192, 192, 0.6)"    // green
                ],
                borderWidth: 1
            }]
        }
    });

});
</script>
@endpush
