
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emploi du temps TDSI</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Arial, sans-serif;
            background: #0f172a;
            color: #e2e8f0;
            padding: 25px;
        }

        header {
            text-align: center;
            padding: 0 0 25px;
            background: linear-gradient(120deg, #1d4ed8, #2563eb);
            margin: -25px -25px 25px;
            padding: 25px;
        }

        header h1 { font-size: 26px; margin-bottom: 8px; }
        header p { color: #dbeafe; }

        .container { max-width: 1150px; margin: auto; }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 18px;
        }

        .card, .panel {
            background: #1e293b;
            border-radius: 12px;
            padding: 18px;
        }

        .stats strong {
            display: block;
            font-size: 27px;
            color: #3b82f6;
        }

        .stats span { color: #94a3b8; font-size: 13px; }

        h2 { font-size: 17px; margin-bottom: 18px; }

        .panel { margin-bottom: 20px; }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        label {
            display: block;
            font-size: 11px;
            color: #94a3b8;
            margin-bottom: 7px;
            text-transform: uppercase;
        }

        input, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #334155;
            border-radius: 7px;
            background: #1e293b;
            color: white;
        }

        button {
            padding: 11px 20px;
            background: #3b82f6;
            color: white;
            border: 0;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover { background: #2563eb; }

        .form-button { margin-top: 15px; }

        .week {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 10px;
        }

        .day {
            background: #0f172a;
            border-radius: 9px;
            min-height: 115px;
            padding: 12px 8px;
            text-align: center;
        }

        .day h3 {
            font-size: 11px;
            color: #94a3b8;
            margin-bottom: 15px;
        }

        .lesson {
            background: #1e293b;
            border-left: 4px solid #eab308;
            border-radius: 6px;
            padding: 9px;
            text-align: left;
            font-size: 11px;
            margin-bottom: 7px;
        }

        .lesson strong { display: block; margin-bottom: 4px; }
        .lesson small { color: #94a3b8; }

        .free { color: #64748b; font-size: 11px; }

        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { padding: 13px 9px; text-align: left; border-bottom: 1px solid #334155; }
        th { color: #94a3b8; font-size: 11px; text-transform: uppercase; }

        .delete {
            background: transparent;
            color: #f87171;
            border: 1px solid #ef4444;
            padding: 7px 12px;
        }

        .delete:hover { background: #7f1d1d; }

        .success {
            background: #14532d;
            color: #bbf7d0;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .errors {
            background: #7f1d1d;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        @media(max-width: 750px) {
            .stats { grid-template-columns: repeat(2, 1fr); }
            .form-grid { grid-template-columns: repeat(2, 1fr); }
            .week { grid-template-columns: repeat(2, 1fr); }
            .panel { overflow-x: auto; }
        }

        @media(max-width: 450px) {
            .form-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<header>
    <h1>Emploi du temps TDSI</h1>
    <p>Gestion simple des cours de l'école</p>
</header>

<div class="container">

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="errors">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <section class="stats">
        <div class="card">
            <strong>{{ $stats['courses'] }}</strong>
            <span>Cours planifiés</span>
        </div>
        <div class="card">
            <strong>{{ $stats['teachers'] }}</strong>
            <span>Enseignants</span>
        </div>
        <div class="card">
            <strong>{{ $stats['rooms'] }}</strong>
            <span>Salles utilisées</span>
        </div>
        <div class="card">
            <strong>{{ $stats['days'] }}</strong>
            <span>Jours occupés</span>
        </div>
    </section>

    <section class="panel">
        <h2>Ajouter un cours</h2>

        <form action="{{ route('timetable.store') }}" method="POST">
            @csrf

            <div class="form-grid">
                <div>
                    <label>Matière</label>
                    <input type="text" name="name" placeholder="Réseaux" value="{{ old('name') }}" required>
                </div>

                <div>
                    <label>Enseignant</label>
                    <input type="text" name="teacher" placeholder="M. Diop" value="{{ old('teacher') }}" required>
                </div>

                <div>
                    <label>Salle</label>
                    <input type="text" name="room" placeholder="Salle 1" value="{{ old('room') }}" required>
                </div>

                <div>
                    <label>Niveau</label>
                    <select name="level" required>
                        <option value="L1">TDSI L1</option>
                        <option value="L2" selected>TDSI L2</option>
                        <option value="L3">TDSI L3</option>
                    </select>
                </div>

                <div>
                    <label>Jour</label>
                    <select name="day" required>
                        @foreach(['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi'] as $day)
                            <option value="{{ $day }}">{{ $day }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>Début</label>
                    <input type="time" name="start_time" required>
                </div>

                <div>
                    <label>Fin</label>
                    <input type="time" name="end_time" required>
                </div>
            </div>

            <div class="form-button">
                <button type="submit">Ajouter le cours</button>
            </div>
        </form>
    </section>

    <section class="panel">
        <h2>Semaine type</h2>

        <div class="week">
            @foreach(['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi'] as $day)
                <div class="day">
                    <h3>{{ strtoupper($day) }}</h3>

                    @php
                        $daySlots = $slots->where('day', $day);
                    @endphp

                    @forelse($daySlots as $slot)
                        <div class="lesson">
                            <strong>{{ substr($slot->start_time, 0, 5) }} – {{ substr($slot->end_time, 0, 5) }}</strong>
                            {{ $slot->name }}
                            <br>
                            <small>{{ $slot->teacher }} · {{ $slot->room }} · {{ $slot->level }}</small>
                        </div>
                    @empty
                        <span class="free">Libre</span>
                    @endforelse
                </div>
            @endforeach
        </div>
    </section>

    <section class="panel">
        <h2>Liste des cours ({{ $slots->count() }})</h2>

        <table>
            <thead>
                <tr>
                    <th>Jour</th>
                    <th>Horaire</th>
                    <th>Niveau</th>
                    <th>Matière</th>
                    <th>Enseignant</th>
                    <th>Salle</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($slots as $slot)
                    <tr>
                        <td>{{ $slot->day }}</td>
                        <td>{{ substr($slot->start_time, 0, 5) }} – {{ substr($slot->end_time, 0, 5) }}</td>
                        <td>{{ $slot->level }}</td>
                        <td>{{ $slot->name }}</td>
                        <td>{{ $slot->teacher }}</td>
                        <td>{{ $slot->room }}</td>
                        <td>
                            <form action="{{ route('timetable.destroy', $slot->id) }}" method="POST"
                                  onsubmit="return confirm('Supprimer ce cours ?')">
                                @csrf
                                @method('DELETE')
                                <button class="delete" type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Aucun cours enregistré pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

</div>
</body>
</html>
