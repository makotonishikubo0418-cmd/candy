window.addEventListener("pageshow",function(e){
	if (e.persisted) {
		window.location.reload();
	}
}, false);
// 電話ボタンのonClickから呼ばれるため、何も送信しない空の関数として残す
function amadareAcRec(tel){
}
