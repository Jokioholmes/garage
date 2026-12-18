@extends('layouts.app')

@section('title', 'Vue d’ensemble du parc automobile')

@section('content')
    <div class="container-page">
        <section class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_minmax(0,26rem)] lg:items-end">
            <div class="reveal">
                <h1 class="text-[clamp(2.75rem,7vw,5rem)] font-extrabold leading-[0.92] tracking-[-0.035em]">
                    Le parc,<br>à jour.
                </h1>
                <p class="mt-4 max-w-md text-lg text-[color:var(--ink-soft)]">
                    Les véhicules en atelier et les interventions du jour, sur un seul registre.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('reparations.index') }}" class="btn btn-primary">Ouvrir le registre</a>
                    <a href="{{ route('vehicules.index') }}" class="btn btn-secondary">Voir le parc</a>
                </div>
            </div>

            <aside class="panel-sunk reveal p-5" style="--reveal-delay: 80ms" aria-labelledby="atelier-titre">
                <div class="flex items-baseline justify-between gap-3">
                    <h2 id="atelier-titre" class="label">En atelier maintenant</h2>
                    <a href="{{ route('vehicules.index', ['statut' => 'reparation']) }}" class="label underline decoration-[color:var(--rule-strong)] underline-offset-2 hover:text-[color:var(--ink)]">
                        Filtrer le parc
                    </a>
                </div>
                <p class="hero-figure mt-3 text-[color:var(--accent-strong)]">{{ $vehiculesEnAtelier }}</p>
                <p class="mt-1 text-sm text-[color:var(--ink-soft)]">
                    {{ $vehiculesEnAtelier > 1 ? 'véhicules immobilisés' : 'véhicule immobilisé' }}
                </p>

                @if ($vehiculesAtelier->isNotEmpty())
                    <ul class="mt-4 flex flex-wrap gap-2">
                        @foreach ($vehiculesAtelier as $vehicule)
                            <li>
                                <a href="{{ route('vehicules.show', $vehicule) }}" class="plate badge badge-accent hover:bg-[color:var(--accent)] hover:text-white transition-colors">
                                    {{ $vehicule->immatriculation }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-4 text-sm text-[color:var(--ink-muted)]">Aucun véhicule immobilisé pour le moment.</p>
                @endif
            </aside>
        </section>

        <section class="mt-12 grid gap-px overflow-hidden rounded-[8px] border border-[color:var(--rule)] bg-[color:var(--rule)] sm:grid-cols-2 lg:grid-cols-4" aria-label="Chiffres du parc">
            <div class="bg-[color:var(--paper-raised)] p-5">
                <p class="label">Véhicules au registre</p>
                <p class="mt-2 text-3xl font-bold tabular-nums">{{ $totalVehicules }}</p>
                <a href="{{ route('vehicules.index') }}" class="mt-2 inline-block text-sm text-[color:var(--ink-soft)] hover:text-[color:var(--ink)]">Parc automobile</a>
            </div>
            <div class="bg-[color:var(--paper-raised)] p-5">
                <p class="label">Interventions</p>
                <p class="mt-2 text-3xl font-bold tabular-nums">{{ $totalInterventions }}</p>
                <a href="{{ route('reparations.index') }}" class="mt-2 inline-block text-sm text-[color:var(--ink-soft)] hover:text-[color:var(--ink)]">Registre complet</a>
            </div>
            <div class="bg-[color:var(--paper-raised)] p-5">
                <p class="label">Techniciens</p>
                <p class="mt-2 text-3xl font-bold tabular-nums">{{ $totalTechniciens }}</p>
                <a href="{{ route('techniciens.index') }}" class="mt-2 inline-block text-sm text-[color:var(--ink-soft)] hover:text-[color:var(--ink)]">Équipe technique</a>
            </div>
            <div class="bg-[color:var(--paper-raised)] p-5">
                <p class="label">Main-d’œuvre cumulée</p>
                <p class="mt-2 text-3xl font-bold tabular-nums">{{ intdiv($dureeTotale, 60) }}<span class="text-lg font-medium text-[color:var(--ink-muted)]"> h</span></p>
                <p class="mt-2 text-sm text-[color:var(--ink-soft)]">{{ sprintf('%02d', $dureeTotale % 60) }} min enregistrées</p>
            </div>
        </section>

        <section class="mt-12 grid gap-8 lg:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)]" aria-labelledby="dernieres-titre">
            <div class="panel overflow-hidden">
                <div class="flex items-center justify-between gap-3 border-b border-[color:var(--rule)] px-5 py-4">
                    <h2 id="dernieres-titre" class="text-xl font-bold">Dernières interventions</h2>
                    <a href="{{ route('reparations.create') }}" class="btn btn-secondary btn-sm">Saisir</a>
                </div>

                @if ($dernieresInterventions->isEmpty())
                    <div class="p-5">
                        <div class="empty-state">
                            <p class="font-semibold">Le registre est vide.</p>
                            <p class="mt-1 text-sm text-[color:var(--ink-soft)]">Enregistrez une première intervention pour suivre l’activité de l’atelier.</p>
                            <a href="{{ route('reparations.create') }}" class="btn btn-primary mt-4">Nouvelle intervention</a>
                        </div>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th scope="col">Date</th>
                                    <th scope="col">Véhicule</th>
                                    <th scope="col">Technicien</th>
                                    <th scope="col">Objet</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dernieresInterventions as $intervention)
                                    <tr>
                                        <td class="whitespace-nowrap tabular-nums">{{ $intervention->date->translatedFormat('d M Y') }}</td>
                                        <td>
                                            @if ($intervention->vehicule)
                                                <a href="{{ route('vehicules.show', $intervention->vehicule) }}" class="plate font-medium underline decoration-[color:var(--rule-strong)] underline-offset-2 hover:text-[color:var(--accent-strong)]">
                                                    {{ $intervention->vehicule->immatriculation }}
                                                </a>
                                            @else
                                                <span class="text-[color:var(--ink-muted)]">Véhicule supprimé</span>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap">
                                            @if ($intervention->technicien)
                                                <a href="{{ route('techniciens.show', $intervention->technicien) }}" class="hover:underline">{{ $intervention->technicien->nom_complet }}</a>
                                            @else
                                                <span class="text-[color:var(--ink-muted)]">Non assigné</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('reparations.show', $intervention) }}" class="line-clamp-2 hover:underline">
                                                {{ \Illuminate\Support\Str::limit($intervention->objet_reparation, 90) }}
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="flex flex-col gap-6">
                <section class="panel p-5" aria-labelledby="equipe-titre">
                    <h2 id="equipe-titre" class="text-xl font-bold">L’équipe</h2>
                    @if ($technicienActif)
                        <p class="label mt-4">Le plus sollicité</p>
                        <p class="mt-1 text-lg font-semibold">{{ $technicienActif->nom_complet }}</p>
                        <p class="text-sm text-[color:var(--ink-soft)]">
                            {{ $technicienActif->specialite ?? 'Expert technique' }}
                        </p>
                        <dl class="mt-4 grid grid-cols-2 gap-4 border-t border-[color:var(--rule)] pt-4">
                            <div>
                                <dt class="label">Interventions</dt>
                                <dd class="mt-1 text-2xl font-bold tabular-nums">{{ $technicienActif->reparations_count }}</dd>
                            </div>
                            <div>
                                <dt class="label">Effectif total</dt>
                                <dd class="mt-1 text-2xl font-bold tabular-nums">{{ $totalTechniciens }}</dd>
                            </div>
                        </dl>
                        <a href="{{ route('techniciens.show', $technicienActif) }}" class="btn btn-secondary btn-sm mt-4">Ouvrir son dossier</a>
                    @else
                        <p class="mt-3 text-sm text-[color:var(--ink-soft)]">Aucun technicien enregistré pour l’instant.</p>
                        <a href="{{ route('techniciens.create') }}" class="btn btn-primary btn-sm mt-4">Ajouter un technicien</a>
                    @endif
                </section>

                <section class="panel p-5" aria-labelledby="ateliervide-titre">
                    <h2 id="ateliervide-titre" class="text-xl font-bold">Véhicules en atelier</h2>
                    @if ($vehiculesAtelier->isEmpty())
                        <p class="mt-3 text-sm text-[color:var(--ink-soft)]">Tous les véhicules du parc sont disponibles.</p>
                    @else
                        <ul class="mt-3 divide-y divide-[color:var(--rule)]">
                            @foreach ($vehiculesAtelier as $vehicule)
                                <li class="flex items-center justify-between gap-3 py-2">
                                    <span>
                                        <span class="plate font-medium">{{ $vehicule->immatriculation }}</span>
                                        <span class="block text-sm text-[color:var(--ink-soft)]">{{ $vehicule->marque }} {{ $vehicule->modele }}</span>
                                    </span>
                                    <a href="{{ route('vehicules.show', $vehicule) }}" class="label underline decoration-[color:var(--rule-strong)] underline-offset-2 hover:text-[color:var(--ink)]">Dossier</a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            </div>
        </section>

        <section id="contact" class="mt-12 scroll-mt-24 border-t border-[color:var(--rule-strong)] pt-6" aria-labelledby="contact-titre">
            <h2 id="contact-titre" class="label">Contact atelier</h2>
            <dl class="mt-3 grid gap-4 sm:grid-cols-3">
                <div>
                    <dt class="text-sm text-[color:var(--ink-muted)]">Adresse</dt>
                    <dd class="mt-1 font-medium">Lomé, Togo</dd>
                </div>
                <div>
                    <dt class="text-sm text-[color:var(--ink-muted)]">Téléphone</dt>
                    <dd class="mt-1 font-medium"><a class="hover:underline" href="tel:+22899209529">(+228) 99209529</a></dd>
                </div>
                <div>
                    <dt class="text-sm text-[color:var(--ink-muted)]">Courriel</dt>
                    <dd class="mt-1 font-medium"><a class="hover:underline" href="mailto:support@Garageexpertauto.tg">support@Garageexpertauto.tg</a></dd>
                </div>
            </dl>
        </section>
    </div>
@endsection
