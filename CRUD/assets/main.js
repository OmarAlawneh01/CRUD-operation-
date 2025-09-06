$(document).ready(function () {

    $("#dialog").dialog({
        autoOpen: false,
        modal: true,
        width: 500,
        height: 'auto'
        
        
    });
//this function for fitching data from database.
    function fetchClients() {
        $.ajax({
            url: "./assets/data.php",
            type: "POST",
            data: { action: "fetch" },
            success: function (res) {
                var response = JSON.parse(res);
                if (response.status == 1) {
                    var data = response.data;
                    var newRow = '';
                    for (var i in data) {
                        newRow += `
                        <tr>
                            <td>${data[i].id}</td>
                            <td>${data[i].name}</td>
                            <td>${data[i].email}</td>
                            <td>${data[i].phone}</td>
                            <td>${data[i].address}</td>
                            <td>${data[i]['creat-at']}</td>
                            <td>
                                <button class='editBtn btn btn-sm btn-primary' 
                                    data-id='${data[i].id}'
                                    data-name='${data[i].name}'
                                    data-email='${data[i].email}'
                                    data-phone='${data[i].phone}'
                                    data-address='${data[i].address}'>Edit</button>
                                <button class='deleteBtn btn btn-sm btn-danger' data-id='${data[i].id}'>Delete</button>
                            </td>
                        </tr>`;
                    }
                    $("#tabledata tbody").html(newRow);
                }
            }
        });
    }

    // dialog for  New Client ---
    $("#newclient").click(function () {
        $("input[name=action]").val("create");
        $("input[name=rowId]").val("");

        $("#dialog").dialog("option", "title", " Make a New Client");
        $("#dialog").dialog("option", "buttons", {
            "Create": function () {
                var clientData = $("#dataFrm").serialize();
                $.ajax({
                    url: "./assets/data.php",
                    type: "POST",
                    data: clientData,
                    success: function (res) {
                        var response = JSON.parse(res);
                        if (response.status == 1) {
                            fetchClients();
                            $("#dialog").dialog("close");
                        } else {
                            alert("Error: " + response.message);
                        }
                    }
                });
            },
            "Close": function () {
                $(this).dialog("close");
            }
        });
        $("#dialog").dialog("open");
    });

    // dialog Edit Client ---
     $(document).on("click", ".editBtn",function () {
        var rowId = $(this).data("id");
        
        $("input[name=action]").val("edit");
        $("input[name=rowId]").val(rowId);
        $("#name").val($(this).data("name"));
        $("#email").val($(this).data("email"));
        $("#phone").val($(this).data("phone"));
        $("#address").val($(this).data("address"));

        $("#dialog").dialog("option", "title", "Edit Client");
        $("#dialog").dialog("option", "buttons", {
            "Update": function () {
                var clientData = $("#dataFrm").serialize();
                $.ajax({
                    url: "./assets/data.php",
                    type: "POST",
                    data: clientData,
                    success: function (res) {
                        var response = JSON.parse(res);
                        if (response.status == 1) {
                            fetchClients();
                            $("#dialog").dialog("close");
                        } else {
                            alert("Error: " + response.message);
                        }
                    }
                });
            },
            "Back to the list": function () {
                $(this).dialog("close");
            }
        });
        $("#dialog").dialog("open");
    });

    // --- Delete Client ---
    $(document).on("click", ".deleteBtn", function () {
        var rowId = $(this).data("id");
        $.ajax({
            url: "./assets/data.php",
            type: "POST",
            data: { action: "delete", rowId: rowId },
            success: function (res) {
                var response = JSON.parse(res);
                if (response.status == 1) {
                    fetchClients();
                } else {
                    alert("Error: " + response.message);
                }
            }
        });
    });

    // --- Initial table load ---
    fetchClients();

});
