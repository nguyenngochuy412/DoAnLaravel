$(document).ready(function () {

    $.get("https://raw.githubusercontent.com/kenzouno1/DiaGioiHanhChinhVN/master/data.json", function(data) {
        localStorage.setItem("info", data);
    })
    var dataVN = JSON.parse(localStorage.info);

    var xhtmlCity = '';
    dataVN.map(function(value ,key) {
        xhtmlCity += `<option value="${value.Name}">${value.Name}</option>`
    })

    $("select[name='city']").html(xhtmlCity);//xuất bằng html thì mặc định hà nội, muốn chọn phường phải làm lại có thể sài append

    $(document).on("change","select[name='city']", function() {
        $("select[name='district_user']").html(`<option value="">Vui lòng chọn quận, huyện</option>`)
        $("select[name='ward_user']").html(`<option value="">Vui lòng chọn phường, xã</option>`)

        var chooseCity = $(this).val();

        dataDistrict = dataVN.filter(function(item) {
            return item.Name == chooseCity;
        });

        xhtmlDistrict = '';
        dataDistrict[0].Districts.map(function (value, key) {
            xhtmlDistrict += `<option value="${value.Name}">${value.Name}</option>`
        })

        $("select[name='district_user']").html(xhtmlDistrict);

        xhtmlWard = ''
        dataDistrict[0].Districts[0].Wards.map(function (value, key) {
            xhtmlWard += `<option value="${value.Name}">${value.Name}</option>`
        })

        $("select[name='ward_user']").html(xhtmlWard);
    });

    $(document).on("change", "select[name='district_user']", function () {
        var chooseCity = $("select[name='city']").val();
        var chooseDistrict = $(this).val();

        dataDistrict = dataVN.filter(function (item) {
            return item.Name == chooseCity;
        });

        dataWard = dataDistrict[0].Districts.filter(function (item) {
            return item.Name == chooseDistrict;
        });

        xhtmlWard = '';

        dataWard[0].Wards.map(function (value, key) {
            xhtmlWard += `<option value="${value.Name}">${value.Name}</option>`
        })

        $("select[name='ward_user']").html(xhtmlWard);
    });
})