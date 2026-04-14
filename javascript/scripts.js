$(document).ready(function(){
	$('#action_menu_btn').click(function(){
		$('.action_menu').toggle();
	});
});

// JavaScript for toggling action menu visibility
document.getElementById("action_menu_btn").addEventListener("click", function() {
    document.getElementById("action_menu").classList.toggle("show");
});

// Close action menu when clicking outside
window.onclick = function(event) {
    if (!event.target.matches('#action_menu_btn')) {
        var dropdowns = document.getElementsByClassName("action_menu");
        for (var i = 0; i < dropdowns.length; i++) {
            var openDropdown = dropdowns[i];
            if (openDropdown.classList.contains('show')) {
                openDropdown.classList.remove('show');
            }
        }
    }
}


// script.js

