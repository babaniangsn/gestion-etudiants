@extends('layouts.admin')

@section('titre', 'Tableau de bord')

@section('contenu')

<style>

.stat-card{
    border:none;
    border-radius:18px;
    overflow:hidden;
    color:white;
    transition:.3s;
    box-shadow:0 10px 25px rgba(0,0,0,.15);
    width:100%;
    height:100%;

}

.stat-card:hover{
    transform:translateY(-6px);
    box-shadow:0 18px 35px rgba(0,0,0,.2);
}

.stat-body{
    padding:25px;
}

.stat-icon{
    width:65px;
    height:65px;
    border-radius:15px;
    background:rgba(255,255,255,.18);
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:28px;
}

.stat-number{
    font-size:34px;
    font-weight:bold;
    word-break:break-word;
}

.info-card{
    border:1px solid #00000045;
    color: #ffffff;
    border-radius:28px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.info-card .card-header{
    text-align:center;
    background:blue;
    border-bottom:none;
    font-weight:bold;
    border-radius:28px 28px 0 0;
}

.activity{
    display:flex;
    align-items:center;
    margin-bottom:15px;
}

.activity i{
    width:40px;
    height:40px;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
    margin-right:15px;
}

footer{
    border-radius:18px;
}
.row{   
    display:flex;
    flex-wrap:wrap;
}

</style>

<div class="container-fluid" style=" padding:10px; border-radius:18px; margin-bottom:20px; tex; border-bottom: 4px solid #070095fe; box-shadow:0 8px 20px rgba(0,0,0,.08); background-color:#ffffff; text-align:center;">
    <h1>Tableau de bord</h1>
</div>


<div class="container-fluid">

    <div class="row g-4">

        <div class="col-12 col-sm-6 col-lg-3">

            <div class="stat-card" style="background:linear-gradient(135deg,#2563eb,#1d4ed8);">

                <div class="stat-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small>Étudiants</small>

                            <div class="stat-number">
                                {{ $stats['total_etudiants'] }}
                            </div>

                        </div>

                        <div class="stat-icon">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-12 col-sm-6 col-lg-3">

            <div class="stat-card" style="background:linear-gradient(135deg,#0ea5e9,#0284c7);">

                <div class="stat-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small>Professeurs</small>

                            <div class="stat-number">
                                {{ $stats['total_professeurs'] }}
                            </div>

                        </div>

                        <div class="stat-icon">
                            <i class="fa-solid fa-chalkboard-user"></i>
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-12 col-sm-6 col-lg-3">

            <div class="stat-card" style="background:linear-gradient(135deg,#16a34a,#15803d);">

                <div class="stat-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small>Cours</small>

                            <div class="stat-number">
                                {{ $stats['total_cours'] }}
                            </div>

                        </div>

                        <div class="stat-icon">
                            <i class="fa-solid fa-book"></i>
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-12 col-sm-6 col-lg-3">

            <div class="stat-card" style="background:linear-gradient(135deg,#ea580c,#c2410c);">

                <div class="stat-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small>Paiements</small>

                            <div class="stat-number">
                                {{ number_format($stats['total_paiements'],0,',',' ') }} F
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="row mt-4 g-4 ">

        <div class="col-lg-6">

            <div class="card info-card">

                <div class="card-header">

                    <i class="fa-solid fa-chart-column"></i>

                    Statistiques du jour

                </div>

                <div class="card-body">

                    <div class="row text-center">

                        <div class="col-md-4">

                            <h1 class="text-success">
                                {{ $stats['presences_aujourdhui'] }}
                            </h1>

                            <p class="text-black"><b>Présences</b></p>

                        </div>

                        <div class="col-md-4">

                            <h1 class="text-danger">
                                {{ $stats['absences_aujourdhui'] }}
                            </h1>

                            <p class="text-black"><b>Absences</b></p>

                        </div>

                        <div class="col-md-4">

                            <h1 class="text-warning">
                                {{ $stats['ratardataires_aujourdhui'] }}
                            </h1>

                            <p class="text-black"><b>Retards</b></p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-6">

            <div class="card info-card ">

                <div class="card-header">

                    Activités récentes

                </div>

                <div class="card-body">

                    <div class="activity">

                        <i class="fa-solid fa-user-plus bg-primary"></i>

                        <div class="text-black">

                            <strong>Nouvel étudiant</strong><br>


                        </div>

                    </div>

                    <div class="activity">

                        <i class="fa-solid fa-chalkboard-user bg-success"></i>

                        <div class="text-black">

                            <strong>Nouveau professeur</strong><br>

                           

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="row mt-4 g-4">

        <div class="col-lg-6">

            <div class="card info-card">

                <div class="card-header">

                    Établissement

                </div>

                <div class="card-body">

                    <table class="table">

                        <tr>

                            <td class="fw-bold">Classes</td>

                            <td class="fw-bold">
                                {{ $stats['total_niveaux'] }}
                            </td>

                        </tr>

                        <tr>

                            <td class="fw-bold">Départements</td>

                            <td class="fw-bold">
                                {{ $stats['total_departements'] }}
                            </td>

                        </tr>

                        <tr>

                            <td class="fw-bold">Cours</td>

                            <td class="fw-bold">
                                {{ $stats['total_cours'] }}
                            </td>

                        </tr>

                    </table>

                </div>

            </div>

        </div>
        
        <div class="col-lg-6">

            <div class="card info-card">

                <div class="card-header">

                    Informations

                </div>

                <div class="card-body">

                    <table class="table">

                        <tr>

                            <td class="fw-bold">Date</td>

                            <td class="fw-bold">
                                {{ date('d/m/Y') }}
                            </td>

                        </tr>

                        <tr>

                            <td class="fw-bold">Administrateur</td>

                            <td class="fw-bold">
                                {{ Auth::user()->name }}
                            </td>

                        </tr>

                        <tr>

                            <td class="fw-bold">Année</td>

                            <td class="fw-bold">
                                {{ date('Y') }}
                            </td>

                        </tr>

                    </table>

                </div>

            </div>

        </div>


       

    </div>
    <!-- ----------------:: -->
     <div class="row mt-4 g-4 ">

        <div class="col-lg-6">

            <div class="card info-card">

                <div class="card-header">

                    📈 Évolution des inscriptions

                </div>

                <div class="card-body container" style="width:100%; height:280px; margin:0 auto;">

                <canvas id="chartEtudiants"></canvas>

                </div>

            </div>

        </div>

        <div class="col-lg-6">

            <div class="card info-card ">

                <div class="card-header">

                    🥧 Répartition des classes

                </div>

                <div class="card-body container" style="width:280px; height:280px; margin:0 auto;">

                    <canvas id="chartClasse"></canvas>

                    </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</div>



<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

new Chart(document.getElementById('chartEtudiants'),{

    type:'line',

    data:{

        labels:@json($mois),

        datasets:[{

            label:'Étudiants',

            data:@json($inscriptionsParMois),

            borderColor:'#2563eb',

            backgroundColor:'rgba(37,99,235,.2)',

            fill:true,

            tension:.4

        }]

    }

});

new Chart(document.getElementById('chartClasse'),{

    type:'doughnut',

    data:{

        labels:@json($etudiantsParClasse->pluck('nom')),

        datasets:[{

            data:@json($etudiantsParClasse->pluck('total')),

            backgroundColor:[
                '#2563eb',
                '#16a34a',
                '#ea580c',
                '#9333ea',
                '#06b6d4',
                '#a50000'
            ]

        }]

    }

});

</script>

@endsection