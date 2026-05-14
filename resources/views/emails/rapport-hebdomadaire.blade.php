<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Rapport hebdomadaire</title>
  <style>
    body { margin: 0; padding: 0; background: #F7F9FC; font-family: 'Segoe UI', Arial, sans-serif; color: #334155; }
    .container { max-width: 600px; margin: 40px auto; background: #ffffff; border: 1px solid #e0eaf8; border-radius: 16px; overflow: hidden; }
    .header { background: #60a5fa; padding: 32px; text-align: center; }
    .header h1 { margin: 0; color: #ffffff; font-size: 20px; font-weight: 700; letter-spacing: -0.3px; }
    .header p { margin: 4px 0 0; color: #dbeafe; font-size: 13px; }
    .body { padding: 32px; }
    .greeting { font-size: 15px; margin-bottom: 24px; color: #475569; }
    .stats-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin-bottom: 28px; }
    .stat-card { background: #F7F9FC; border: 1px solid #e0eaf8; border-radius: 12px; padding: 16px; text-align: center; }
    .stat-value { font-size: 28px; font-weight: 800; color: #60a5fa; line-height: 1; margin-bottom: 4px; }
    .stat-label { font-size: 11px; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.06em; font-weight: 600; }
    .section-title { font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.08em; margin: 0 0 12px; }
    .memoire-row { padding: 12px 0; border-bottom: 1px solid #f1f5f9; }
    .memoire-row:last-child { border-bottom: none; }
    .memoire-titre { font-size: 13px; font-weight: 600; color: #1e293b; margin: 0 0 3px; }
    .memoire-meta { font-size: 11px; color: #94a3b8; margin: 0; }
    .badge { display: inline-block; font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 6px; margin-left: 6px; vertical-align: middle; }
    .badge-publie { background: #d1fae5; color: #059669; }
    .badge-pre_valide { background: #e0f2fe; color: #0284c7; }
    .badge-en_attente { background: #fef3c7; color: #d97706; }
    .badge-rejete { background: #fee2e2; color: #dc2626; }
    .cta { text-align: center; margin: 32px 0 8px; }
    .btn { display: inline-block; background: #60a5fa; color: #ffffff; text-decoration: none; font-weight: 700; font-size: 13px; padding: 12px 28px; border-radius: 10px; }
    .footer { background: #F7F9FC; border-top: 1px solid #e0eaf8; padding: 20px 32px; text-align: center; font-size: 11px; color: #94a3b8; }
  </style>
</head>
<body>
<div class="container">
  <div class="header">
    <h1>Rapport hebdomadaire</h1>
    <p>Bibliothèque numérique &mdash; Semaine du {{ $semaine }}</p>
  </div>
  <div class="body">
    <p class="greeting">Bonjour,<br>Voici le résumé de l'activité de la bibliothèque numérique cette semaine.</p>

    <p class="section-title">Statistiques de la semaine</p>
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-value">{{ $stats['nouveaux_depots'] }}</div>
        <div class="stat-label">Nouveaux dépôts</div>
      </div>
      <div class="stat-card">
        <div class="stat-value">{{ $stats['valides'] }}</div>
        <div class="stat-label">Validés</div>
      </div>
      <div class="stat-card">
        <div class="stat-value">{{ $stats['rejetes'] }}</div>
        <div class="stat-label">Rejetés</div>
      </div>
      <div class="stat-card">
        <div class="stat-value" style="color: #f59e0b;">{{ $stats['en_attente'] }}</div>
        <div class="stat-label">En attente</div>
      </div>
    </div>

    @if(isset($derniersMemoires) && $derniersMemoires->isNotEmpty())
      <p class="section-title">Derniers mémoires publiés</p>
      @foreach($derniersMemoires as $m)
        <div class="memoire-row">
          <p class="memoire-titre">
            {{ $m->titre }}
            <span class="badge badge-publie">Publié</span>
          </p>
          <p class="memoire-meta">{{ $m->etudiant->user->prenom }} {{ $m->etudiant->user->nom }} &mdash; {{ $m->filiere->nom }} &mdash; {{ $m->date_depot->format('d/m/Y') }}</p>
        </div>
      @endforeach
    @endif

    @if(isset($enAttente) && $enAttente > 0)
      <div style="background: #fef3c7; border: 1px solid #fde68a; border-radius: 10px; padding: 14px 18px; margin: 24px 0; font-size: 13px; color: #92400e;">
        <strong>{{ $enAttente }} mémoire(s)</strong> en attente de validation administrative.
      </div>
    @endif

    <div class="cta">
      <a href="{{ config('app.url') }}/admin/validations" class="btn">Accéder à l'administration</a>
    </div>
  </div>
  <div class="footer">
    Cet e-mail est envoyé automatiquement chaque lundi matin.<br>
    &copy; {{ date('Y') }} Bibliothèque numérique institutionnelle
  </div>
</div>
</body>
</html>
