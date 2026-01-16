$(function () {
    btnSuivant1();
    function btnSuivant1() {
        //recuperé les valeurs d'un formulaire avec js
        var form_data = $('#frmEnregistrerEtudiant').serializeArray();
        console.log(form_data);
        $.ajax({
            url: "partials/action.php",
            method: "POST",
            data: data_form,
            dataType: "html",
            success: function (result) {
                $('#result').html(result);
            }
        })
        $('body').delegate('.btnSuivant1', 'click', function (e) {
           $('.bloc_annee_statut_etudiant').hide(1000);
            $('.bloc_filiere_niveau_classe_scolarite').show(1000);
        });
    }
    btnPrecedant();
    function btnPrecedant() {
        $('body').delegate('.btnPrecedant', 'click', function (e) {
            $('.bloc_annee_statut_etudiant').show(1000);
            $('.bloc_filiere_niveau_classe_scolarite').hide(1000);
        });
    }
    // affichage de classe en fonction du niveau
    selectClasseByNiveau();
    function selectClasseByNiveau() {
        $('body').delegate('#niveau', 'change', function (e) {
            e.preventDefault();
            var id_niv, id_fil;
            id_niv = $(this).val();
            id_fil = $("#filiere").val();
            if (id_niv == '' || id_fil == '') {
                alert("Veuillez choisir une filière ou un niveau ");
            } else {
                $('.bloc_classe').show(1000);
                chargerClasse(id_fil, id_niv);
            }
        });
    }

    // 
    selectClasseByFiliere();
    function selectClasseByFiliere() {
        $('body').delegate('#filiere', 'change', function (e) {
            e.preventDefault();
            var id_niv, id_fil;
            id_fil = $(this).val();
            id_niv = $("#niveau").val();
            if (id_niv == '' || id_fil == '') {
                alert("Veuillez choisir une filière ou un niveau ");
            } else {
                $('.bloc_classe').show(1000);
                chargerClasse(id_fil, id_niv);
            }
        });
    }
    // chargement de classe par filière et niveau
    function chargerClasse(f, n) {
        $.ajax({
            url: "partials/action.php",
            method: "POST",
            data: { btnChargerClasse: 1, id_niv: n, id_fil: f },
            dataType: "html",
            success: function (result) {
                $('#selectClasse').html(result);
            }
        })
    }

    // affichage de champ scolarite
    showScolariteByClasse();
    function showScolariteByClasse() {
        $('body').delegate('#selectClasse', 'change', function (e) {
            e.preventDefault();
            var n, s, a;
            n = $("#niveau").val();
            s = $("#statut").val();
            a = $("#annee").val();
            alert(s);
            chargeScolarite(n, s, a);
            if (s == '' || a == '' || n == '') {
                alert("Veuillez choisir le statut,le niveau et l'année académique ");
            } else {
                $('.bloc_scolarite').show(1000);
                chargeScolarite(n, s, a);
            }

        })
    }

    // Chargé scolarite
    function chargeScolarite(n, s, a) {
        $.ajax({
            url: "partials/action.php",
            method: "POST",
            data: {btnChargerScolarite:1,id_niv:n,id_stat:s,id_an:a},
            dataType: "html",
            success: function (result) {
                console.log(result);
                $('#scolarite').val(result);
            }
        });
    }

    //action sur le boutton d'activation
    btnActiver();
    function btnActiver() {
        $('body').delegate('.btn_activer', 'click', function (e) {
            //bloque l'action du lien
            e.preventDefault();
            var id = $(this).attr("href");
            var rep = confirm("voulez vous activer cette année academique ?");
            if (rep == true) {
                $.ajax({
                    url: "partials/action.php",
                    method: "POST",
                    data: { btnActiver: 1, id_an: id },
                    dataType: "html",
                    success: function (result) {
                        if (result == "ok") {
                            alert("Année activée avec success");
                            window.location.href = "annee.php";
                        } else {
                            alert(result);
                        }
                    }
                })
            }
        })
    }
});