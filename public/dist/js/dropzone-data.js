/*Dropzone Init*/
$(function(){
	"use strict";
	Dropzone.options.myAwesomeDropzone = {
		init: function() {
            let myDropzone = this;
			this.on("queuecomplete", function(file) {
                if(myDropzone.getRejectedFiles().length){
                    showError("Error","Failed to upload one or more files")
                }else{
                    showSuccess("Good job!", "Uploading Finished !",)
                    window.location.reload();
                }
			});
		},
		addRemoveLinks: true,
		dictResponseError: 'Server not Configured',
		// acceptedFiles: "xml",
		maxFilesize: 17 //MB
	};

});

