/*Dropzone Init*/
$(function(){
	"use strict";
    let dropErrors=[];
	Dropzone.options.myAwesomeDropzone = {
		init: function() {
            let myDropzone = this;
			this.on("queuecomplete", function(file) {
                if(dropErrors.length){
                    showError("Error","Failed to upload one or more files");
                    console.log(dropErrors)
                }else{
                    showSuccess("Good job!", "Uploading Finished !")
                    window.location.reload();
                }
			});
		},
        autoProcessQueue: true,
		addRemoveLinks: true,
		dictResponseError: 'Server not Configured',
		// acceptedFiles: "xml",
		maxFilesize: 17 //MB
        ,
        /*success(file) {

            this.removeFile(file);
        },*/
        error:function(file, message) {

            if (file.previewElement) {
                file.previewElement.classList.add("dz-error");
                if (typeof message !== "string" && message.error) {
                    message = message.error;
                }
                for (let node of file.previewElement.querySelectorAll(
                    "[data-dz-errormessage]"
                )) {
                    node.textContent = message;
                }
            }
            dropErrors.push([file.name]);
        }
	};

});

