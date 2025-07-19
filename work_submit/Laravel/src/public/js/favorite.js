/*
 * ATTENTION: An "eval-source-map" devtool has been used.
 * This devtool is neither made for production nor for readable output files.
 * It uses "eval()" calls to create a separate source file with attached SourceMaps in the browser devtools.
 * If you are trying to read the output file, select a different devtool (https://webpack.js.org/configuration/devtool/)
 * or disable the default devtool with "devtool: false".
 * If you are looking for production-ready output files, see mode: "production" (https://webpack.js.org/configuration/mode/).
 */
/******/ (() => { // webpackBootstrap
/******/ 	"use strict";
/******/ 	var __webpack_modules__ = ({

/***/ "./resources/js/favorite.js":
/*!**********************************!*\
  !*** ./resources/js/favorite.js ***!
  \**********************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

eval("__webpack_require__.r(__webpack_exports__);\n/* harmony export */ __webpack_require__.d(__webpack_exports__, {\n/* harmony export */   initFavoriteButtons: () => (/* binding */ initFavoriteButtons)\n/* harmony export */ });\nvar isProcessing = false;\n\n// CSRF用トークンをmetaタグから取得する関数（追加）\nfunction getCsrfToken() {\n  var meta = document.querySelector('meta[name=\"csrf-token\"]');\n  return meta ? meta.getAttribute('content') : '';\n}\n\n// クッキーからXSRFトークンを取得\nfunction getCookie(name) {\n  var value = \"; \".concat(document.cookie);\n  var parts = value.split(\"; \".concat(name, \"=\"));\n  if (parts.length === 2) return parts.pop().split(';').shift();\n}\nfunction initFavoriteButtons() {\n  var favIcons = document.querySelectorAll('.fav_icon');\n  if (!favIcons.length) return;\n  favIcons.forEach(function (favIcon) {\n    favIcon.addEventListener('click', function () {\n      var _this = this;\n      if (isProcessing) return;\n      isProcessing = true;\n      var isFavorited = this.classList.contains('fav_on');\n      var toggleUrl = this.dataset.toggleUrl;\n      fetch(toggleUrl, {\n        method: 'POST',\n        headers: {\n          'Content-Type': 'application/json',\n          'X-XSRF-TOKEN': getCookie('XSRF-TOKEN'),\n          'X-CSRF-TOKEN': getCsrfToken(),\n          // 🔥 これ追加！！\n          'Accept': 'application/json'\n        },\n        credentials: 'include',\n        body: JSON.stringify({\n          action: isFavorited ? 'remove' : 'add'\n        })\n      }).then(function (response) {\n        if (!response.ok) throw new Error(\"HTTP \".concat(response.status));\n        return response.json();\n      }).then(function (data) {\n        if (data.status === 'added') {\n          _this.classList.add('fav_on');\n        } else if (data.status === 'removed') {\n          _this.classList.remove('fav_on');\n        }\n        location.reload();\n      })[\"catch\"](function (error) {\n        console.error('通信エラー:', error);\n        alert('通信エラーが発生しました');\n      })[\"finally\"](function () {\n        isProcessing = false;\n      });\n    });\n  });\n}//# sourceURL=[module]\n//# sourceMappingURL=data:application/json;charset=utf-8;base64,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QyxjQUFjLENBQUM7TUFDekIsQ0FBQyxDQUFDLFdBQ00sQ0FBQyxZQUFNO1FBQ1hqRCxZQUFZLEdBQUcsS0FBSztNQUN4QixDQUFDLENBQUM7SUFDTixDQUFDLENBQUM7RUFDTixDQUFDLENBQUM7QUFDTiIsInNvdXJjZXMiOlsid2VicGFjazovLy8uL3Jlc291cmNlcy9qcy9mYXZvcml0ZS5qcz80ODBhIl0sInNvdXJjZXNDb250ZW50IjpbImxldCBpc1Byb2Nlc3NpbmcgPSBmYWxzZTtcblxuLy8gQ1NSRueUqOODiOODvOOCr+ODs+OCkm1ldGHjgr/jgrDjgYvjgonlj5blvpfjgZnjgovplqLmlbDvvIjov73liqDvvIlcbmZ1bmN0aW9uIGdldENzcmZUb2tlbigpIHtcbiAgICBjb25zdCBtZXRhID0gZG9jdW1lbnQucXVlcnlTZWxlY3RvcignbWV0YVtuYW1lPVwiY3NyZi10b2tlblwiXScpO1xuICAgIHJldHVybiBtZXRhID8gbWV0YS5nZXRBdHRyaWJ1dGUoJ2NvbnRlbnQnKSA6ICcnO1xufVxuXG4vLyDjgq/jg4Pjgq3jg7zjgYvjgolYU1JG44OI44O844Kv44Oz44KS5Y+W5b6XXG5mdW5jdGlvbiBnZXRDb29raWUobmFtZSkge1xuICAgIGNvbnN0IHZhbHVlID0gYDsgJHtkb2N1bWVudC5jb29raWV9YDtcbiAgICBjb25zdCBwYXJ0cyA9IHZhbHVlLnNwbGl0KGA7ICR7bmFtZX09YCk7XG4gICAgaWYgKHBhcnRzLmxlbmd0aCA9PT0gMikgcmV0dXJuIHBhcnRzLnBvcCgpLnNwbGl0KCc7Jykuc2hpZnQoKTtcbn1cblxuZXhwb3J0IGZ1bmN0aW9uIGluaXRGYXZvcml0ZUJ1dHRvbnMoKSB7XG4gICAgY29uc3QgZmF2SWNvbnMgPSBkb2N1bWVudC5xdWVyeVNlbGVjdG9yQWxsKCcuZmF2X2ljb24nKTtcbiAgICBpZiAoIWZhdkljb25zLmxlbmd0aCkgcmV0dXJuO1xuXG4gICAgZmF2SWNvbnMuZm9yRWFjaChmYXZJY29uID0+IHtcbiAgICAgICAgZmF2SWNvbi5hZGRFdmVudExpc3RlbmVyKCdjbGljaycsIGZ1bmN0aW9uICgpIHtcbiAgICAgICAgICAgIGlmIChpc1Byb2Nlc3NpbmcpIHJldHVybjtcbiAgICAgICAgICAgIGlzUHJvY2Vzc2luZyA9IHRydWU7XG5cbiAgICAgICAgICAgIGNvbnN0IGlzRmF2b3JpdGVkID0gdGhpcy5jbGFzc0xpc3QuY29udGFpbnMoJ2Zhdl9vbicpO1xuICAgICAgICAgICAgY29uc3QgdG9nZ2xlVXJsID0gdGhpcy5kYXRhc2V0LnRvZ2dsZVVybDtcblxuICAgICAgICAgICAgZmV0Y2godG9nZ2xlVXJsLCB7XG4gICAgICAgICAgICAgICAgbWV0aG9kOiAnUE9TVCcsXG4gICAgICAgICAgICAgICAgaGVhZGVyczoge1xuICAgICAgICAgICAgICAgICAgICAnQ29udGVudC1UeXBlJzogJ2FwcGxpY2F0aW9uL2pzb24nLFxuICAgICAgICAgICAgICAgICAgICAnWC1YU1JGLVRPS0VOJzogZ2V0Q29va2llKCdYU1JGLVRPS0VOJyksXG4gICAgICAgICAgICAgICAgICAgICdYLUNTUkYtVE9LRU4nOiBnZXRDc3JmVG9rZW4oKSwgLy8g8J+UpSDjgZPjgozov73liqDvvIHvvIFcbiAgICAgICAgICAgICAgICAgICAgJ0FjY2VwdCc6ICdhcHBsaWNhdGlvbi9qc29uJ1xuICAgICAgICAgICAgICAgIH0sXG4gICAgICAgICAgICAgICAgY3JlZGVudGlhbHM6ICdpbmNsdWRlJyxcbiAgICAgICAgICAgICAgICBib2R5OiBKU09OLnN0cmluZ2lmeSh7XG4gICAgICAgICAgICAgICAgICAgIGFjdGlvbjogaXNGYXZvcml0ZWQgPyAncmVtb3ZlJyA6ICdhZGQnXG4gICAgICAgICAgICAgICAgfSlcbiAgICAgICAgICAgIH0pXG4gICAgICAgICAgICAudGhlbihyZXNwb25zZSA9PiB7XG4gICAgICAgICAgICAgICAgaWYgKCFyZXNwb25zZS5vaykgdGhyb3cgbmV3IEVycm9yKGBIVFRQICR7cmVzcG9uc2Uuc3RhdHVzfWApO1xuICAgICAgICAgICAgICAgIHJldHVybiByZXNwb25zZS5qc29uKCk7XG4gICAgICAgICAgICB9KVxuICAgICAgICAgICAgLnRoZW4oZGF0YSA9PiB7XG4gICAgICAgICAgICAgICAgaWYgKGRhdGEuc3RhdHVzID09PSAnYWRkZWQnKSB7XG4gICAgICAgICAgICAgICAgICAgIHRoaXMuY2xhc3NMaXN0LmFkZCgnZmF2X29uJyk7XG4gICAgICAgICAgICAgICAgfSBlbHNlIGlmIChkYXRhLnN0YXR1cyA9PT0gJ3JlbW92ZWQnKSB7XG4gICAgICAgICAgICAgICAgICAgIHRoaXMuY2xhc3NMaXN0LnJlbW92ZSgnZmF2X29uJyk7XG4gICAgICAgICAgICAgICAgfVxuICAgICAgICAgICAgICAgIGxvY2F0aW9uLnJlbG9hZCgpO1xuICAgICAgICAgICAgfSlcbiAgICAgICAgICAgIC5jYXRjaChlcnJvciA9PiB7XG4gICAgICAgICAgICAgICAgY29uc29sZS5lcnJvcign6YCa5L+h44Ko44Op44O8OicsIGVycm9yKTtcbiAgICAgICAgICAgICAgICBhbGVydCgn6YCa5L+h44Ko44Op44O844GM55m655Sf44GX44G+44GX44GfJyk7XG4gICAgICAgICAgICB9KVxuICAgICAgICAgICAgLmZpbmFsbHkoKCkgPT4ge1xuICAgICAgICAgICAgICAgIGlzUHJvY2Vzc2luZyA9IGZhbHNlO1xuICAgICAgICAgICAgfSk7XG4gICAgICAgIH0pO1xuICAgIH0pO1xufVxuIl0sIm5hbWVzIjpbImlzUHJvY2Vzc2luZyIsImdldENzcmZUb2tlbiIsIm1ldGEiLCJkb2N1bWVudCIsInF1ZXJ5U2VsZWN0b3IiLCJnZXRBdHRyaWJ1dGUiLCJnZXRDb29raWUiLCJuYW1lIiwidmFsdWUiLCJjb25jYXQiLCJjb29raWUiLCJwYXJ0cyIsInNwbGl0IiwibGVuZ3RoIiwicG9wIiwic2hpZnQiLCJpbml0RmF2b3JpdGVCdXR0b25zIiwiZmF2SWNvbnMiLCJxdWVyeVNlbGVjdG9yQWxsIiwiZm9yRWFjaCIsImZhdkljb24iLCJhZGRFdmVudExpc3RlbmVyIiwiX3RoaXMiLCJpc0Zhdm9yaXRlZCIsImNsYXNzTGlzdCIsImNvbnRhaW5zIiwidG9nZ2xlVXJsIiwiZGF0YXNldCIsImZldGNoIiwibWV0aG9kIiwiaGVhZGVycyIsImNyZWRlbnRpYWxzIiwiYm9keSIsIkpTT04iLCJzdHJpbmdpZnkiLCJhY3Rpb24iLCJ0aGVuIiwicmVzcG9uc2UiLCJvayIsIkVycm9yIiwic3RhdHVzIiwianNvbiIsImRhdGEiLCJhZGQiLCJyZW1vdmUiLCJsb2NhdGlvbiIsInJlbG9hZCIsImVycm9yIiwiY29uc29sZSIsImFsZXJ0Il0sInNvdXJjZVJvb3QiOiIifQ==\n//# sourceURL=webpack-internal:///./resources/js/favorite.js\n");

/***/ })

/******/ 	});
/************************************************************************/
/******/ 	// The require scope
/******/ 	var __webpack_require__ = {};
/******/ 	
/************************************************************************/
/******/ 	/* webpack/runtime/define property getters */
/******/ 	(() => {
/******/ 		// define getter functions for harmony exports
/******/ 		__webpack_require__.d = (exports, definition) => {
/******/ 			for(var key in definition) {
/******/ 				if(__webpack_require__.o(definition, key) && !__webpack_require__.o(exports, key)) {
/******/ 					Object.defineProperty(exports, key, { enumerable: true, get: definition[key] });
/******/ 				}
/******/ 			}
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/hasOwnProperty shorthand */
/******/ 	(() => {
/******/ 		__webpack_require__.o = (obj, prop) => (Object.prototype.hasOwnProperty.call(obj, prop))
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/make namespace object */
/******/ 	(() => {
/******/ 		// define __esModule on exports
/******/ 		__webpack_require__.r = (exports) => {
/******/ 			if(typeof Symbol !== 'undefined' && Symbol.toStringTag) {
/******/ 				Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 			}
/******/ 			Object.defineProperty(exports, '__esModule', { value: true });
/******/ 		};
/******/ 	})();
/******/ 	
/************************************************************************/
/******/ 	
/******/ 	// startup
/******/ 	// Load entry module and return exports
/******/ 	// This entry module can't be inlined because the eval-source-map devtool is used.
/******/ 	var __webpack_exports__ = {};
/******/ 	__webpack_modules__["./resources/js/favorite.js"](0, __webpack_exports__, __webpack_require__);
/******/ 	
/******/ })()
;