@extends('layout')
@section('title', 'DETAILS')
@section('css')
    @vite('resources/css/paroisse.scss')
@endsection

@section('body')
    <div class="body_header d_flex jc_between ai_center">
        <h1 class="body_header_title">Détail de {{$paroissien->firstname}} {{$paroissien->lastname}}</h1>

        <div class="btn_block d_flex ai_center">
            @can('paroissiens.update')
                <a href="{{route('paroissiens.update', $paroissien->id)}}" class="btn btn_main btn_outline">
                    <i class="fa fa-pencil"></i>
                    <span>Modifier</span>
                </a>
            @endcan
        </div>
    </div>
    <div class="card">
        <div class="card_content">
            @livewire('Alert')
            <div class="group">
                <h1>Informations personnelles</h1>
                <table>
                    <thead>
                        <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Genre</th>
                        <th>Lieu naissance</th>
                        <th>Date naissance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                        <td>
                            <span>{{$paroissien->firstname}}</span>
                        </td>
                        <td>
                            <span>{{$paroissien->lastname}}</span>
                        </td>
                        <td><span>{{$paroissien->genre == 'h' ? 'Homme' : 'Femme'}}</span></td>
                        <td><span>{{$paroissien->birthplace}}</span></td>
                        <td><span>{{$paroissien->birthdate}}</span></td>
                        </tr>
                    </tbody>
                </table>
                <table>
                    <thead>
                        <tr>
                        <th>Email</th>
                        <th>Adresse</th>
                        <th>Téléphone</th>
                        <th>Niveau d'étude</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                        <td>
                            <span>{{$paroissien->email}}</span>
                        </td>
                        <td>
                            <span>{{$paroissien->address}}</span>
                        </td>
                        <td><span>{{$paroissien->phone}}</span></td>
                        <td><span>{{$paroissien->school_level}}</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="group  ">
                <h1>Informations sur ses engagements</h1>
                <table>
                    <thead>
                        <tr>
                        <th>Dime</th>
                        <th>Offrande de construction</th>
                        {{-- <th>Offrande de recolte</th> --}}
                        <th>Dette dime</th>
                        <th>Dette construction</th>
                        <th>Pourcentage de versement</th>
                        <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($engagementsData as $engagement)
                            <tr>
                                <td>
                                    <span>{{formatNumber($engagement["recu"]["dime"])}} / {{formatNumber($engagement["dime"])}} FCFA</span>
                                </td>
                                <td><span>{{formatNumber($engagement["recu"]["cotisation"])}} / {{formatNumber($engagement["cotisation"])}} FCFA</span></td>
                                <td><span>{{formatNumber($engagement["recu"]["detteDime"])}} / {{formatNumber($engagement["detteDime"])}} FCFA</span></td>
                                <td><span>{{formatNumber($engagement["recu"]["detteCotisation"])}} / {{formatNumber($engagement["detteCotisation"])}} FCFA</span></td>
                                <td><span>{{$engagement["taux"]}}%</span></td>
                                <td><span>{{$engagement["taux"] == 100 ? "Terminé" : "Non achevé"}}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="group group_to_hidden">
    <h1>Informations paroisses</h1>
    <table>
        <thead>
            <tr>
            <th>Ancien matricule</th>
            <th>Nouveau matricule</th>
            <th>Catégorie</th>
            <th>Date Baptême</th>
            <th>Date Confirmation</th>
            <th>Date Adhésion</th>
            </tr>
        </thead>
        <tbody>
            <tr>
            <td>
                <span>{{$paroissien->old_matricule}}</span>
            </td>
            <td>
                <span>{{$paroissien->new_matricule}}</span>
            </td>
            <td><span>{{$paroissien->categorie}}</span></td>
            <td><span>{{$paroissien->baptise_date}}</span></td>
            <td><span>{{$paroissien->confirm_date}}</span></td>
            <td><span>{{$paroissien->adhesion_date}}</span></td>
            </tr>
        </tbody>
    </table>
</div>

<!-- NOUVELLE SECTION : Associations Multiples -->
<div class="group">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h1>Associations</h1>
        @can('paroissiens.update')
            <button class="btn btn_main" onclick="manageAssociations()" style="width: auto; padding: 0.5rem 1rem; font-size: 0.8rem;">
                <i class="fa fa-edit"></i>
                <span>Gérer</span>
            </button>
        @endcan
    </div>
    
    @if($paroissien->associations && $paroissien->associations->count() > 0)
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1rem; margin-bottom: 1rem;">
            @foreach($paroissien->associations as $association)
                <div style="border: 2px solid {{ $association->pivot->is_primary ? '#631E0F' : '#E5E5E5' }}; border-radius: 8px; padding: 1rem; background: {{ $association->pivot->is_primary ? '#FFF3E0' : '#F9F9F9' }};">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
                        <h3 style="margin: 0; color: {{ $association->pivot->is_primary ? '#631E0F' : '#333' }}; font-size: 1rem;">
                            {{ $association->name }}
                        </h3>
                        @if($association->pivot->is_primary)
                            <span style="background: #631E0F; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.7rem; font-weight: bold;">
                                PRINCIPALE
                            </span>
                        @endif
                    </div>
                    
                    <div style="font-size: 0.85rem; color: #666;">
                        <div style="margin-bottom: 0.25rem;">
                            <strong>Statut:</strong> 
                            <span style="color: {{ $association->pivot->statut == 'actif' ? 'green' : ($association->pivot->statut == 'inactif' ? 'red' : 'orange') }};">
                                {{ ucfirst($association->pivot->statut) }}
                            </span>
                        </div>
                        
                        @if($association->pivot->date_adhesion)
                            <div style="margin-bottom: 0.25rem;">
                                <strong>Date d'adhésion:</strong> {{ \Carbon\Carbon::parse($association->pivot->date_adhesion)->format('d/m/Y') }}
                            </div>
                        @endif
                        
                        @if($association->pivot->notes)
                            <div style="margin-bottom: 0.25rem;">
                                <strong>Notes:</strong> {{ $association->pivot->notes }}
                            </div>
                        @endif
                        
                        @can('paroissiens.update')
                            <div style="margin-top: 0.5rem; display: flex; gap: 0.5rem;">
                                @if(!$association->pivot->is_primary)
                                    <button onclick="setPrimary({{ $association->id }})" style="background: #28a745; color: white; border: none; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.7rem; cursor: pointer;">
                                        Définir principale
                                    </button>
                                @endif
                                
                                @if($paroissien->associations->count() > 1)
                                    <button onclick="removeAssociation({{ $association->id }}, '{{ $association->name }}')" style="background: #dc3545; color: white; border: none; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.7rem; cursor: pointer;">
                                        Retirer
                                    </button>
                                @endif
                            </div>
                        @endcan
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Statistiques des associations -->
        <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; border: 1px solid #dee2e6;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 1rem; text-align: center;">
                <div>
                    <div style="font-size: 1.5rem; font-weight: bold; color: #631E0F;">{{ $paroissien->associations->count() }}</div>
                    <div style="font-size: 0.8rem; color: #666;">Total</div>
                </div>
                <div>
                    <div style="font-size: 1.5rem; font-weight: bold; color: #28a745;">{{ $paroissien->associations->where('pivot.statut', 'actif')->count() }}</div>
                    <div style="font-size: 0.8rem; color: #666;">Actives</div>
                </div>
                <div>
                    <div style="font-size: 1.5rem; font-weight: bold; color: #F3C84F;">{{ $paroissien->associations->where('pivot.is_primary', true)->count() }}</div>
                    <div style="font-size: 0.8rem; color: #666;">Principale</div>
                </div>
                <div>
                    <div style="font-size: 1.5rem; font-weight: bold; color: #6c757d;">{{ $paroissien->associations->where('pivot.statut', 'inactif')->count() }}</div>
                    <div style="font-size: 0.8rem; color: #666;">Inactives</div>
                </div>
            </div>
        </div>
    @else
        <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 8px; border: 1px solid #dee2e6;">
            <div style="font-size: 2rem; color: #ccc; margin-bottom: 1rem;">
                <i class="fa fa-users"></i>
            </div>
            <h3 style="color: #666; margin-bottom: 0.5rem;">Aucune association</h3>
            <p style="color: #999; margin-bottom: 1rem;">Ce paroissien n'est affilié à aucune association.</p>
            @can('paroissiens.update')
                <button class="btn btn_main" onclick="manageAssociations()" style="width: auto; padding: 0.5rem 1rem;">
                    <i class="fa fa-plus"></i>
                    <span>Ajouter à une association</span>
                </button>
            @endcan
        </div>
    @endif
</div>
            <div class="group group_to_hidden">
                <h1>Informations supplémentaires</h1>
                <table>
                    <thead>
                        <tr>
                        <th>Nom père</th>
                        <th>Nom mère</th>
                        <th>Statut Matrimonial</th>
                        <th>Epoux(se)</th>
                        <th>Enfant</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                        <td><span>{{$paroissien->father_name}}</span></td>
                        <td><span>{{$paroissien->mother_name}}</span></td>
                        <td><span>{{$paroissien->marital_status_text}}</span></td>
                        <td><span>{{$paroissien->wife_or_husban_name ? $paroissien->wife_or_husban_name : 'non-renseigner'}}</span></td>
                        <td><span>{{$paroissien->nb_children | 0}}</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="group group_to_hidden">
                <h1>Informations Situation</h1>
                <table>
                    <thead>
                        <tr>
                        <th>Situation</th>
                        <th>Profession</th>
                        <th>Poste occupé</th>
                        <th>Lieu de service</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                        <td><span>{{$paroissien->situation}}</span></td>
                        <td><span>{{$paroissien->job ? $paroissien->job : 'non-renseigner'}}</span></td>
                        <td><span>{{$paroissien->job_poste ? $paroissien->job_poste : 'non-renseigner'}}</span></td>
                        <td><span>{{$paroissien->service_place ? $paroissien->service_place : 'non-renseigner'}}</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <button id="hide_btn" type="button" class="btn">Voir plus</button>
        </div>
    </div>

    <div class="modal_wrapper">
        <div class="card modal">
            <div class="modal_header">
                <h1>Désactivation d'un paroissien</h1>
                <i class="fa fa-plus js_cross"></i>
            </div>
            <div class="modal_body">
                <p>Souhaitez-vous vraiment désactiver le paroissien <span>{{$paroissien->firstname}} {{$paroissien->lastname}}</span>?</p>

                <div class="btn_block add_block d_flex ai_center jc_center w_100">
                    <a href="#" class="btn btn_main btn_outline js_abort">
                        <span>Annuler</span>
                    </a>
                    <a href="#" class="btn">
                        <span>Confirmer</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('js')
    <script>
        // modal
        const modal_cross = document.querySelector('.js_cross')
        const btn_abort = document.querySelector('.js_abort')
        const modal = document.querySelector('.modal_wrapper')
        const hide_items = document.querySelectorAll('.group_to_hidden')
        const hide_btn = document.querySelector('button#hide_btn')

        modal_cross.addEventListener('click', ()=>{
            if(modal.classList.contains('show')){
                modal.classList.remove('show')
            }else{
                modal.classList.add('show')
            }
        })
        btn_abort.addEventListener('click', (e)=>{
            e.preventDefault()
            if(modal.classList.contains('show')){
                modal.classList.remove('show')
            }else{
                modal.classList.add('show')
            }
        })
        hide_btn.addEventListener('click', (e)=>{
            hide_items.forEach(h => {
                h.classList.toggle('show')
                hide_btn.innerText = h.classList.contains('show') ? 'Voir moins' : "Voir plus"
            });
        })

        // Fonctions pour la gestion des associations
function manageAssociations() {
    // Rediriger vers la page de gestion des associations
    window.location.href = "{{ route('paroissiens.associations', $paroissien->id) }}";
}

function setPrimary(associationId) {
    if (confirm('Définir cette association comme principale ?')) {
        fetch(`/paroissiens/{{ $paroissien->id }}/associations/${associationId}/primary`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content || "{{ csrf_token() }}"
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success || response.ok) {
                location.reload();
            } else {
                alert('Erreur lors de la modification');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors de la modification');
        });
    }
}

function removeAssociation(associationId, associationName) {
    if (confirm(`Retirer ce paroissien de l'association "${associationName}" ?`)) {
        fetch(`/paroissiens/{{ $paroissien->id }}/associations/${associationId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content || "{{ csrf_token() }}"
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success || response.ok) {
                location.reload();
            } else {
                alert('Erreur lors de la suppression');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors de la suppression');
        });
    }
}
    </script>

@endsection
