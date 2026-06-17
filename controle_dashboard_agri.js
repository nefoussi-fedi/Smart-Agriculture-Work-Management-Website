document.addEventListener('DOMContentLoaded', function() {

    const deleteButtons = document.querySelectorAll('.btn.delete');
    
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Voulez-vous vraiment supprimer cette offre ?')) {
                e.preventDefault(); 
            }
        });
    });
});