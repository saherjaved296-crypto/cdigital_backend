!(function (i) {
  "use strict";
  var e = function () {
    (this.$body = i("body")),
      (this.$wrapper = i("#wrapper")),
      (this.$btnFullScreen = i("#btn-fullscreen")),
      (this.$leftMenuButton = i(".button-menu-mobile")),
      (this.$menuItem = i(".has_sub > a"));
  };
  (e.prototype.initNicescroll = function () {
    i(".niceScrollleft").niceScroll({
      height: "auto",
      position: "right",
      scrollspeed: 40,
      cursorcolor: "#ddd",
      cursorwidth: "8px",
    });
  }),
    (e.prototype.initLeftMenuCollapse = function () {
      var t = this;
      this.$leftMenuButton.on("click", function (e) {
        e.preventDefault(),
          t.$body.toggleClass("fixed-left-void"),
          t.$wrapper.toggleClass("enlarged");
      });
    }),
    (e.prototype.initComponents = function () {
      i('[data-toggle="tooltip"]').tooltip(),
        i('[data-toggle="popover"]').popover();
    }),
    (e.prototype.initFullScreen = function () {
      this.$btnFullScreen.on("click", function (e) {
        e.preventDefault(),
          document.fullscreenElement ||
          document.mozFullScreenElement ||
          document.webkitFullscreenElement
            ? document.cancelFullScreen
              ? document.cancelFullScreen()
              : document.mozCancelFullScreen
              ? document.mozCancelFullScreen()
              : document.webkitCancelFullScreen &&
                document.webkitCancelFullScreen()
            : document.documentElement.requestFullscreen
            ? document.documentElement.requestFullscreen()
            : document.documentElement.mozRequestFullScreen
            ? document.documentElement.mozRequestFullScreen()
            : document.documentElement.webkitRequestFullscreen &&
              document.documentElement.webkitRequestFullscreen(
                Element.ALLOW_KEYBOARD_INPUT
              );
      });
    }),
    (e.prototype.initMenu = function () {
      var n = this;
      function o() {
        var e = i(document).height();
        e > i(".body-content").height() && i(".body-content").height(e);
      }
      n.$menuItem.on("click", function () {
        var e = i(this).parent(),
          t = e.find("> ul");
        return (
          n.$body.hasClass("sidebar-collapsed") ||
            (t.is(":visible")
              ? t.slideUp(300, function () {
                  e.removeClass("nav-active"),
                    i(".body-content").css({ height: "" }),
                    o();
                })
              : (i(".has_sub").each(function () {
                  var e = i(this);
                  e.hasClass("nav-active") &&
                    e.find("> ul").slideUp(300, function () {
                      e.removeClass("nav-active");
                    });
                }),
                e.addClass("nav-active"),
                t.slideDown(300, function () {
                  o();
                }))),
          !1
        );
      });
    }),
    (e.prototype.activateMenuItem = function () {
      i("#sidebar-menu a").each(function () {
        this.href == window.location.href &&
          (i(this).addClass("active"),
          i(this).parent().addClass("active"),
          i(this).parent().parent().prev().addClass("active"),
          i(this).parent().parent().parent().addClass("active"),
          i(this).parent().parent().prev().click());
      });
    }),
    (e.prototype.Preloader = function () {
      i(window).load(function () {
        i("#status").fadeOut(),
          i("#preloader").delay(350).fadeOut("slow"),
          i("body").delay(350).css({ overflow: "visible" });
      });
    }),
    (e.prototype.init = function () {
      this.initNicescroll(),
        this.initLeftMenuCollapse(),
        this.initComponents(),
        this.initFullScreen(),
        this.initMenu(),
        this.activateMenuItem(),
        this.Preloader();
    }),
    (i.MainApp = new e()),
    (i.MainApp.Constructor = e);
})(window.jQuery),
  (function (e) {
    "use strict";
    window.jQuery.MainApp.init();
  })();

  function deleteItem(id) {
    // e.preventDefault()

    const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
            confirmButton: "btn btn-success",
            cancelButton: "btn btn-danger",
        },
        buttonsStyling: false,
    });

    swalWithBootstrapButtons
        .fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#fcb03b",
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "No, cancel!",
            reverseButtons: true,
        })
        .then((result) => {
            if (result.isConfirmed) {
                id.closest("form").submit();
            } else if (
                /* Read more about handling dismissals below */
                result.dismiss === Swal.DismissReason.cancel
            ) {
                swalWithBootstrapButtons.fire(
                    "Cancelled",
                    "Your Item is safe :)",
                    "error"
                );
            }
        });
    return false;
}

$("#checkAll").on("change", function () {
  var isChecked = $(this).prop("checked");
  $(".permissionCheckbox").prop("checked", isChecked);
});

$(".ModuleAllCheckbox").on("change", function () {
  // Get the state of the "All" checkbox in the row
  var isChecked = $(this).prop("checked");
  // Update the state of all permission checkboxes in the row accordingly
  $(this)
      .closest("tr")
      .find(".permissionCheckbox")
      .prop("checked", isChecked);
});

$("select").select2();

$(document).ready(function () {
  $('#filter').change(function () {
      let searchValue = $(this).val(); // Get selected value
      let currentUrl = window.location.href; // Get current URL
      let baseUrl = currentUrl.split('?')[0]; // Strip existing query params
      let newUrl = baseUrl + (searchValue ? '?row=' + searchValue : ''); // Build new URL
      window.location.href = newUrl; // Redirect to new URL
  });
});



$("#addbtn").on("click", function () {
  var row = $("#nearestRow"); 
  var clonedRow = row.clone();
  clonedRow.find("input").val("");
  const columnClass = calculateColumnClass(clonedRow);
  console.log(columnClass)
  clonedRow.append('<div class="form-group '+columnClass+' mb-0 mt-4"><button class="btn btn-danger mt-1 cursor-pointer" id="removeBtn" onclick="remove($(this))" type="button"><i class="fa fa-times fa-large"></i></button></div>')
  $("#appendToDiv").append(clonedRow);
});

function remove(remove){
  remove.closest("#nearestRow").remove()
}
function calculateColumnClass(row) {
  let totalWidth = 0;
  row.children('.form-group').each(function () {
      const classes = $(this).attr('class').split(' '); // Get all classes
      classes.forEach(cls => {
          if (cls.startsWith('col-md-')) {
              const colValue = parseInt(cls.replace('col-md-', ''), 10); // Extract column value
              totalWidth += colValue; // Add to total width
          }
      });
  });
  console.log(totalWidth)
    const remainingColumns = 12 - totalWidth;
     // Calculate the remaining columns
    
     if (remainingColumns >= 3) {
      return 'col-md-3';
  } else if (remainingColumns === 2) {
      return 'col-md-2';
  } else {
      return 'col-md-1 text-center';
  }
}



