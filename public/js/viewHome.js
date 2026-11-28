//import Notiflix from "notiflix";
import { Fkb, FiMeta, fiPostFormData, fiPostJson, testOrakSoftUi } from "../orak_modules/orak-util-js/orak-util-js.js";
import { FimCdgMssqlOpts } from "./ocgmeta/FimCdgMssqlOpts.js";
import { FimOsfFdr } from "./ocgmeta/FimOsfFdr.js";


viewHomeInit();

/**
 * 
 * @param {HTMLElement|null} element 
 * @param {string} value 
 * @param {string} textContent 
 */
function addOption(element, value, textContent) {

  if (element instanceof HTMLSelectElement) {
    const option = document.createElement("option");
    option.value = value;
    option.textContent = textContent;
    element.appendChild(option);
  }

}

/**
 * 
 * @param {HTMLElement|null} element 
 * @param {FiMeta} fiMeta
 * 
 */
function addOptionByFimAndLnKey(element, fiMeta) {

  if (element instanceof HTMLSelectElement) {
    const option = document.createElement("option");
    //fiMeta.ftLnKey == null → true olur, eğer değer null veya undefined ise.
    option.value = (fiMeta.ftLnKey != null) ? fiMeta.ftLnKey.toString() : "";
    option.textContent = fiMeta.getTxValueNtn();
    element.appendChild(option);
  }

}

/**
 * FiCol ve FiMeta ve FkbCol sınıfları için option ekleme fonksiyonu
 * 
 * @param {HTMLElement|null} elementById 
 * @param {string} txIdSeciniz 
 */
function addFiClassOptsToElem(elementById, txIdSeciniz = "0") {

  if (elementById instanceof HTMLSelectElement) {
    addOption(elementById, txIdSeciniz, "Select");
    addOption(elementById, "2", "FiMeta Class");
    addOption(elementById, "3", "FkbCol Class");
    addOption(elementById, "1", "FiCol Class");
    //addOption(elementById, "4", "FiMeta Class");
  }

}

export function viewHomeInit() {

  let txIdSeciniz = "0";

  let eleSelCsharp = document.getElementById("selCsharp");
  addFiClassOptsToElem(eleSelCsharp);

  let eleSelPhp = document.getElementById("selPhp");
  addFiClassOptsToElem(eleSelPhp);

  let eleSelTs = document.getElementById("selTs");
  addFiClassOptsToElem(eleSelTs);

  let eleSelJs = document.getElementById("selJs");
  addFiClassOptsToElem(eleSelJs);

  let eleSelJava = document.getElementById("selJava");
  addFiClassOptsToElem(eleSelJava);
  addOption(eleSelJava, "4", "FiCol Class (FicClass)");

  let eleSelSql = document.getElementById("selSql");
  addOption(eleSelSql, txIdSeciniz, "Select");
  addOptionByFimAndLnKey(eleSelSql, FimCdgMssqlOpts.mssqlCreateTable());
  addOptionByFimAndLnKey(eleSelSql, FimCdgMssqlOpts.mssqlAlterTable());

  let eleSelMysql = document.getElementById("selMysql");
  addOption(eleSelMysql, txIdSeciniz, "Select");
  addOptionByFimAndLnKey(eleSelMysql, FimCdgMssqlOpts.mssqlCreateTable());
  addOptionByFimAndLnKey(eleSelMysql, FimCdgMssqlOpts.mssqlAlterTable());

  let eleSelSqLite = document.getElementById("selSqlite");
  addOption(eleSelSqLite, txIdSeciniz, "Select");
  addOptionByFimAndLnKey(eleSelSqLite, FimCdgMssqlOpts.mssqlCreateTable());

  //addOptionByFimAndLnKey(selSqlite, FimCdgMssqlOpts.mssqlAlterTable());

  // Reset other selects when one changes
  const codeSelects = [eleSelCsharp, eleSelPhp, eleSelTs, eleSelJava, eleSelSql, eleSelJs, eleSelMysql, eleSelSqLite];

  function resetOtherSelects(changedSelect) {
    codeSelects.forEach(s => {
      if (!(s instanceof HTMLSelectElement)) return;
      if (s === changedSelect) return;
      s.value = txIdSeciniz;
    });
  }

  codeSelects.forEach(s => {
    if (!(s instanceof HTMLSelectElement)) return;
    s.addEventListener('change', function () {
      //console.log("changed");
      resetOtherSelects(this);
    });
  });

}


//import { fiBsModal, testOrakSoftUi } from '../../orak_modules/orak-util-js/orak-util-js.js';
//fiBsModal(`<p>OrakSoft UI modülü başarıyla yüklendi!</p>`,"orakSoftUiModal",false);

//let fkb = new Fkb();
//import { Fdr } from './libs/orak-util-js.js';

//console.log(testOrakSoftUi("dünya"));
//let fiCol = new FiCol();


//console.log(testOrakSoftUi("dünya"));
// function addOption(element, value, textContent) {
//   const option = document.createElement("option");
//   option.value = value;
//   option.textContent = textContent;
//   element.appendChild(option);
// }

class Ocg {

  static actReadEntityList(event) {

    event.preventDefault();

    console.log("actReadEntityList method called");

    let eleInputFile = document.getElementById("excelFile");

    // Eğer dosya seçilmediyse işlemi durdur
    if (!(eleInputFile instanceof HTMLInputElement) || !eleInputFile.files || eleInputFile.files.length === 0) {
      alert('Please select a DML file.');
      return;
    }

    const form = document.querySelector('form');

    // Convert form element to FormData before sending
    const formData = new FormData(form);

    fiPostFormData('/getEntityList', formData)
      .then((result) => {
        console.log(result);
        return result.json();
      })
      .then((data) => {
        console.log(data);
        if (data.entities) {
          /** {HTMLSelectElement} eleSelEntity */
          let eleSelEntity = document.getElementById("selEntity");
          if (!(eleSelEntity instanceof HTMLSelectElement)) return;
          eleSelEntity.options.length = 0;

          /** {string} entity */
          data.entities.forEach(entity => {
            addOption(eleSelEntity, entity, entity);
          });

        }
        //fiBsModal('<pre>' + data.result.refValue + '</pre>');
      }).catch((err) => {
        alert('Hata: ' + err);
      });
  }


  static actGenCode(event) {

    event.preventDefault();

    console.log("actGenCode method called");

    const form = document.querySelector('form');

    // Convert form element to FormData before sending
    const formData = new FormData(form);
    formData.delete('excelFile');
    
    for (const [key, value] of formData.entries()) {
      console.log(`${key}:`, value);
    }

    fiPostFormData('/genCode', formData)
      .then((result) => {
        console.log(result);
        return result.json();
      })
      .then((data) => {
        console.log(data);
        let txCode = data[FimOsfFdr.fdTxValue().ftTxKey];
        //console.log('txcode:'+ txCode);
        if (txCode) {
          /** {HTMLElement} eleEntity */
          let eleEntity = document.getElementById("divCodeBlock");
          if (!(eleEntity instanceof HTMLElement)) return;
          eleEntity.innerHTML = '';
          eleEntity.innerHTML = '<pre>' + txCode + '</pre>';
        }
        //fiBsModal('<pre>' + data.result.refValue + '</pre>');
      }).catch((err) => {
        alert('Hata: ' + err);
      });
  }


  static actExecCommand(event) {

    event.preventDefault();

    console.log("actExecCommand method called");

    const form = document.querySelector('form');
    const formData = new FormData(form);

    fiPostFormData('/execCmd', formData)
      .then(async (result) => {
        let text = await result.text();
        let isJson = false;
        let data = null;
        try {
          data = JSON.parse(text);
          isJson = true;
        } catch (e) {
          isJson = false;
        }
        if (isJson) {
          // JSON ise ekrana yaz
          let eleEntity = document.getElementById("divCodeBlock");
          if (!(eleEntity instanceof HTMLElement)) return;
          eleEntity.innerHTML = '';
          //JSON.stringify(data, null, 2)
          eleEntity.innerHTML = '<pre>' + data.fdTxValue + '</pre>';
        } else {
          // CSV ise dosya olarak indir
          const blob = new Blob([text], { type: 'text/csv' });
          const url = URL.createObjectURL(blob);
          const a = document.createElement('a');
          a.href = url;
          // Dosya adında timestamp ekle
          const timestamp = new Date().toISOString().replace(/[-:.TZ]/g, "");
          a.download = `export_${timestamp}.csv`;
          document.body.appendChild(a);
          a.click();
          document.body.removeChild(a);
          URL.revokeObjectURL(url);
        }
      })
      .catch((err) => {
        alert('Hata: ' + err);
      });
  }

  static actReadDmlTestPost(event) {

    event.preventDefault();
    
    console.log("actReadDmlTestPost method called");

    fiPostJson('/testpost', {
      veri: 'örnek'
    })
      .then((result) => {
        console.log(result);
        return result.json();
      })
      .then((data) => {
        console.log(data);
        //fiBsModal('<pre>' + data.result.refValue + '</pre>');
      }).catch((err) => {
        alert('Hata: ' + err);
      });
  }

  static actTest(event) {

    event.preventDefault();

    console.log("actNotiflixTest method called");

    Notiflix.Notify.success('This is a Notiflix test message!');
  }


}

// window.ocg nesnesi yoksa oluştur
window.ocg = window.ocg || Ocg;
