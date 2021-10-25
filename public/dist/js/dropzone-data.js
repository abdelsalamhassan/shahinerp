/*Dropzone Init*/
$(function(){
	"use strict";
	Dropzone.options.myAwesomeDropzone = {
		init: function() {
			this.on("queuecomplete", function(file) { 
					swal("Good job!", "Uploading Finished !", "success");
					window.location.reload();
			});
		},
		addRemoveLinks: true,
		dictResponseError: 'Server not Configured',
		// acceptedFiles: "xml",
		maxFilesize: 6 //MB
	};
	
});

