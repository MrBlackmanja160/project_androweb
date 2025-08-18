function fotoActivityChange(elem) {
    let input = $(elem);
    let id = input.attr("id");
    let tempId = input.data("temp-id");
    let idjenisfoto = input.data("idjenisfoto");
    let base_url = input.data("base_url");

    let img = $("img[id='img-" + id + "']");

    let file = input.prop("files")[0];

    // New file name
    let extension = file.name.substr((file.name.lastIndexOf('.') + 1));
    let newFileName = id + "-" + tempId + "." + extension;

    // Upload
    let formData = new FormData()
    formData.append('temp_id', tempId);
    formData.append('idjenisfoto', idjenisfoto);
    formData.append('file', file, newFileName);
    $.LoadingOverlay("show");
    $.ajax({
        url: base_url + 'hq/Fotoactivity/do_upload', // <-- point to server-side PHP script 
        dataType: 'text',  // <-- what to expect back from the PHP script, if anything
        cache: false,
        contentType: false,
        processData: false,
        data: formData,
        type: 'post',
        success: function (response) {
            console.log(response);
            let json = JSON.parse(response);
            let success = json.success;
            let error = json.error;
            if (!success) {
                swal(error, {
                    icon: "warning"
                });
            } else {
                if (file) {
                    img.attr("src", URL.createObjectURL(file));
                }
            }

            $.LoadingOverlay("hide");
        }
    });
}

function fotoactivitysmdChange(elem) {
    let input = $(elem);
    let id = input.attr("id");
    let tempId = input.data("temp-id");
    let idjenisfoto = input.data("idjenisfoto");
    let base_url = input.data("base_url");


    let img = $("img[id='img-" + id + "']");

    let file = input.prop("files")[0];

    // New file name
    let extension = file.name.substr((file.name.lastIndexOf('.') + 1));
    let newFileName = id + "-" + tempId + "." + extension;

    // Upload
    let formData = new FormData()
    formData.append('temp_id', tempId);
    formData.append('idjenisfoto', idjenisfoto);
    formData.append('file', file, newFileName);
    $.LoadingOverlay("show");
    $.ajax({
        url: base_url + 'hq/Fotoactivitysmd/do_upload', // <-- point to server-side PHP script 
        dataType: 'text',  // <-- what to expect back from the PHP script, if anything
        cache: false,
        contentType: false,
        processData: false,
        data: formData,
        type: 'post',
        success: function (response) {
            console.log(response);
            let json = JSON.parse(response);
            let success = json.success;
            let error = json.error;
            if (!success) {
                swal(error, {
                    icon: "warning"
                });
            } else {
                if (file) {
                    img.attr("src", URL.createObjectURL(file));
                }
            }

            $.LoadingOverlay("hide");
        }
    });
}