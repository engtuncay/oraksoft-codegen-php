<?php

namespace App\Controllers;

use Codegen\FiMetas\App\FimOcgForm;
use Codegen\Modals\CgbCodegen;
use Codegen\Modals\CogMssql;
use Codegen\Modals\CogDbDefs;
use Codegen\Modals\CogDbSqlite;
use Codegen\Modals\CogMysql;
use Codegen\Modals\CgbUidGen;
use Codegen\Modals\CgbUtils;
use Codegen\Modals\CogSpecsCsharp;
use Codegen\Modals\CogCSharpFiCol;
use Codegen\Modals\CogCsharpFiMeta;
use Codegen\Modals\CogCSharpFkbCol;
use Codegen\Modals\CogSpecsJava;
use Codegen\Modals\CogJavaFecClass;
use Codegen\Modals\CogJavaFicClass;
use Codegen\Modals\CogJavaFiMeta;
use Codegen\Modals\CogJavaFkbCol;
use Codegen\Modals\CogSpecsJs;
use Codegen\Modals\CogJsFiMeta;
use Codegen\Modals\CogJsFkbCol;
use Codegen\Modals\CogSpecsPhp;
use Codegen\Modals\CogPhpFiCol;
use Codegen\Modals\CogPhpFiMeta;
use Codegen\Modals\CogPhpFkbCol;
use Codegen\Modals\CogTsFiMeta;
use Codegen\Modals\CogTsFkbCol;
use Codegen\Modals\CogSpecsTs;
use Codegen\OcgConfigs\OcgLogger;
use CodeIgniter\RESTful\ResourceController;
use Config\Services;
use Engtuncay\Phputils8\FiCores\FiStrbui;
use Engtuncay\Phputils8\FiCsvs\FiCsv;
use Engtuncay\Phputils8\FiDbs\FiQuery;
use Engtuncay\Phputils8\FiDtos\Fdr;
use Engtuncay\Phputils8\FiDtos\Fkb;
use Engtuncay\Phputils8\FiDtos\FiResponse;
use Engtuncay\Phputils8\FiDtos\FkbList;
use Engtuncay\Phputils8\FiExcels\FiExcel;
use Engtuncay\Phputils8\FiPdos\FiPdo;

class Api extends ResourceController
{
  public function index()
  {
    return $this->respond(['message' => 'API is working (index)']);
  }

  public function testpost()
  {
    $request = Services::request();
    $data = $request->getJSON();
    //$musTXTEMAIL = $this->request->getJSON()->musTXTEMAIL;
    return $this->respond(['result' => ['refValue' => 'Gelen veri: ' . json_encode($data, JSON_UNESCAPED_UNICODE)]]);
  }

  public function testget()
  {
    return $this->respond(['message' => 'API is working (testget)']);
  }

  public function getEntityList()
  {
    log_message('info', 'Api::getEntityList called');

    $request = Services::request();
    $file = $request->getFile('excelFile');

    if ($file && $file->isValid() && !$file->hasMoved()) {
      $originalName = $file->getClientName();

      $fdr = CgbCodegen::convertFileToFkbList($file);

      /** @var FkbList[] $mapEntityToFkbList */
      $fiwEntity = CgbUtils::genFkbAsEntityList($fdr->getFkbListInit());

      // $satirBilgi = 'Satır Sayısı: ' . $fdr->getFkbListInit()->size();

      // if ($fdr->getFkbListInit()->size() > 0) {
      // }
      session()->set('fkblist', $fdr->getFkbListInit());      

      $fkbResponse = new Fkb();
      $fkbResponse->add('filename', $originalName);
      $fkbResponse->add('lnRows', $fdr->getFkbListInit()->size());
      $fkbResponse->add('entities', $fiwEntity->getArrValue());

      // ['lnRows' => $fdr->getFkbListInit()->size(), 'fileName' => $originalName ], status: 200);
      return $this->respond($fkbResponse->getParams(), status: 200);
    }

    return $this->respond(['error' => 'Dosya yok veya geçersiz'], 400);
  }

  public function genCode()
  {
    OcgLogger::debug("genCode() called");

    $request = Services::request();
    //$uploadedFile = $request->getFile('excelFile');

    //log_message('info', print_r($request,true));
    //log_message('info', print_r($request->getPost(),true));

    //$fkbPost = new Fkb($request->getPost());
    //if ($file && $file->isValid() && !$file->hasMoved()) {

    $fdrData = new Fdr();
    //---- Code Üretimi
    $fdrCodegen =  new Fdr();

    // $txCodeGenExtra = "";

    // /** @var DtoCodeGen[] $arrDtoCodeGenPack */
    // $arrDtoCodeGenPack = [];

    // $sbTxCodeGen = new FiStrbui();
    // $fkbListData = new FkbList();
    // $data = $request->getPost();

    // Form verilerini al
    $selCsharp = $request->getPost('selCsharp');
    $selTs = $request->getPost('selTs');
    $selPhp = $request->getPost('selPhp');
    $selJava = $request->getPost('selJava');
    $selSql = $request->getPost('selSql');
    $selJs = $request->getPost('selJs');
    $selMysql = $request->getPost('selMysql');
    $selSqlite = $request->getPost('selSqlite');
    $formTxEntity = $request->getPost('selEntity');

    // $uploadedFile = $this->request->getFile('excelFile'); // $_FILES['excelFile'];
    // log_message('info', 'File uploaded: ' . print_r($uploadedFile, true));

    // Dosya geçici olarak kaydediliyor
    // $_SESSION["uploaded_file"] = $_FILES["excelFile"]["name"];

    // if ($uploadedFile['error'] !== UPLOAD_ERR_OK) {
    //   //die('Dosya yüklenirken hata oluştu.');
    //   $fdrData->setTxValue("Dosya yüklenirken Hata oluştu.");
    //   //goto endExcelOkuma;
    // }

    // Dosya uzantısını al
    // $fileExtension = pathinfo($uploadedFile->getClientPath(), PATHINFO_EXTENSION);

    // //log_message('info', 'file extension:' . $fileExtension);

    // $allowedExtensions = ['xlsx', 'xls', 'csv'];

    // if (!in_array(strtolower($fileExtension), $allowedExtensions)) {
    //   $mess = 'Geçersiz dosya formatı. Sadece csv dosyaları yükleyebilirsiniz.';
    //   $fdrData->setTxValue($mess);
    //   goto endExcelOkuma;
    // }

    // $fdrData = CgbCodegen::convertFileToFkbList($uploadedFile);
    // $fkbListData = $fdrData->getFkbListInit();
    // MEDFIX fkblist meta'dan almalı
    $fkbListData = session()->get('fkblist');

    /** @var Fkb $fkbEntityToFkbList */
    $fkbEntityToFkbList = CgbUtils::genFkbMapAsTxEntityToFkl($fkbListData);

    $fkbListEntity = null;

    if ($fkbEntityToFkbList->has($formTxEntity)) {
      $fkbListEntity = $fkbEntityToFkbList->getValue($formTxEntity);
      //$fdrCodegen = CgmMssqlserver::actGenSqlCreateTableByEntity($fkbListEntity);
    }

    if ($formTxEntity && !$fkbListEntity) {
      $fdrData->setTxValue("Seçilen entity bulunamadı: " . $formTxEntity);
      // MEDFIX goto yerine direk return edilmeli
      goto endExcelOkuma;
    }

    // echo var_export($fdr->getFkbList(), true);
    // echo PHP_EOL;

    //stdClass nesnesine dönüştür
    //$formObject = (object)$formData;

    $cogSpecs = null;
    $cogGenCode = null;

    // FiCol
    if ($selCsharp > 0) $cogSpecs = new CogSpecsCsharp();
    if ($selPhp > 0) $cogSpecs = new CogSpecsPhp();
    if ($selJava > 0) $cogSpecs = new CogSpecsJava();
    if ($selTs > 0) $cogSpecs = new CogSpecsTs();
    if ($selJs > 0) $cogSpecs = new CogSpecsJs();

    #Csharp CogSpecs
    if ($selCsharp == 1) $cogGenCode = new CogCSharpFiCol();
    if ($selCsharp == 2 || $selCsharp == 4) $cogGenCode = new CogCsharpFiMeta();
    if ($selCsharp == 3) $cogGenCode = new CogCSharpFkbCol();

    #Php CogSpecs
    if ($selPhp == 1) $cogGenCode = new CogPhpFiCol();
    if ($selPhp == 2 || $selPhp == 4) $cogGenCode = new CogPhpFiMeta();
    if ($selPhp == 3) $cogGenCode = new CogPhpFkbCol();

    //---- Java
    if ($selJava == 1) $cogGenCode = new CogJavaFecClass();
    if ($selJava == 2) $cogGenCode = new CogJavaFiMeta();
    if ($selJava == 3) $cogGenCode = new CogJavaFkbCol();
    if ($selJava == 4) $cogGenCode = new CogJavaFicClass();

    //---- Typescript
    if ($selTs == 3) $cogGenCode = new CogTsFkbCol();
    if ($selTs == 2 ||  $selTs == 4) $cogGenCode = new CogTsFiMeta();

    if ($selJs == 3) $cogGenCode = new CogJsFkbCol();
    if ($selJs == 2 ||  $selJs == 4) $cogGenCode = new CogJsFiMeta();

    // ColClass üretimi (C#, Java, Php, Js)
    $selClassType = max($selPhp, $selJava, $selCsharp, $selTs, $selJs);

    if ($selClassType > 0 && $cogSpecs && $cogGenCode) {
      $fdrCodegen = CgbCodegen::genCodeColClass($fkbListEntity, $cogSpecs, $cogGenCode, $selClassType);
    }

    if ($selSql == 1) {
      $fdrCodegen = CogMssql::actGenCreateTableByEntity($fkbListEntity);
    }

    if ($selSql == 2) {
      $fdrCodegen = CogMssql::actGenAlterTableByEntity($fkbListEntity);
    }

    if ($selMysql == 1) {
      $fdrCodegen = CogMysql::actGenCreateTableByEntity($fkbListEntity);
    }

    if ($selMysql == 2) {
      $fdrCodegen = CogMysql::actGenAlterTableByEntity($fkbListEntity);
    }

    if ($selSqlite == 1) {
      $fdrCodegen = CogDbSqlite::actGenCreateTableByEntity($fkbListEntity);
    }

    endExcelOkuma:

    //$fkbReturn = CgmApiUtil::genFkbReturn($fdrCodegen);
    // (codegen)[../Views/codegen.php] 
    
    return $this->respond($fdrCodegen->genArrResponse(), 200);

    // return $this->response->setJSON([
    //     'status' => 'error',
    //     'message' => 'File upload failed'
    // ]);
  }

  public function execCmd()
  {
    $request = Services::request();
    $command = $request->getPost(FimOcgForm::txCustomCmd()->key());
    $txDbProfile = $request->getPost(FimOcgForm::selDbProfile()->key());

    $arrCliArgs = CgbUtils::parseCliParameters($command);

    // Güvenlik kontrolü: Sadece belirli komutlara izin ver
    $allowedCommands = ['excel', 'dml', 'cuid', 'uid', 'table-list','sfid']; // İzin verilen komutlar
    $txCmd = $arrCliArgs['cmd'] ?? '';
    if (!in_array($txCmd, $allowedCommands)) {
      $fdr = new Fdr();
      $fdr->setTxMessage('Bu komuta izin verilmiyor.');
      //$fdr->setCode(403);

      return $this->respond($fdr->genArrResponse(), 403);
    }

    if (strcasecmp($txCmd, 'dml') === 0) {
      // Excel komutu için özel işlem yapabilirsiniz
      // Örneğin, belirli bir Excel dosyasını işlemek gibi
      $fdr = CogDbDefs::getCodeByTable($txDbProfile, $arrCliArgs);

      if ($fdr->isTrueBoResult()) {
        return response()
          ->setHeader('Content-Type', 'text/csv')
          ->setHeader('Content-Disposition', 'attachment; filename="export.csv"')
          ->setBody($fdr->getTxValue());
      } else {
        //$fdr->setTxValue('DML komutu çalıştırılırken hata oluştu. Parametreler: ' . json_encode($arrCliArgs));
      }

      //$fdr->setTxValue('DML komutu çalıştırıldı. Parametreler: ' . json_encode($arrCliArgs));
      return $this->respond($fdr->genArrResponse(), 200);
    }

    if (strcasecmp($txCmd, 'cuid') === 0) {
      // Excel komutu için özel işlem yapabilirsiniz
      // Örneğin, belirli bir Excel dosyasını işlemek gibi
      $fdr = CgbUidGen::genCuid($arrCliArgs['count'] ?? 1);

      $fdr->setArrValue($arrCliArgs);

      // Komutu çalıştır ve çıktıyı yakala
      // $output = shell_exec($command . ' 2>&1'); // Hata çıktısını da yakalamak için

      return $this->respond($fdr->genArrResponse(), 200);
    }


    if (strcasecmp($txCmd, 'uid') === 0) {
      // Excel komutu için özel işlem yapabilirsiniz
      // Örneğin, belirli bir Excel dosyasını işlemek gibi
      $fdr = CgbUidGen::genUid($arrCliArgs['count'] ?? 1);

      $fdr->setArrValue($arrCliArgs);

      // Komutu çalıştır ve çıktıyı yakala
      // $output = shell_exec($command . ' 2>&1'); // Hata çıktısını da yakalamak için

      return $this->respond($fdr->genArrResponse(), 200);
    }

    if (strcasecmp($txCmd, 'table-list') === 0) {
      // Excel komutu için özel işlem yapabilirsiniz
      // Örneğin, belirli bir Excel dosyasını işlemek gibi
      $fdr = CogDbDefs::getTableList($txDbProfile, $arrCliArgs);

      if ($fdr->isTrueBoResult()) {
        return $this->respond($fdr->genArrResponse(), 200);
      } else {
        //$fdr->setTxValue('DML komutu çalıştırılırken hata oluştu. Parametreler: ' . json_encode($arrCliArgs));
      }

      //$fdr->setTxValue('DML komutu çalıştırıldı. Parametreler: ' . json_encode($arrCliArgs));
      return $this->respond($fdr->genArrResponse(), 200);
    }

    if (strcasecmp($txCmd, 'sfid') === 0) {
      // Excel komutu için özel işlem yapabilirsiniz
      // Örneğin, belirli bir Excel dosyasını işlemek gibi
      $fdr = CgbUidGen::genSfId($arrCliArgs['count'] ?? 1);

      if ($fdr->isTrueBoResult()) {
        return $this->respond($fdr->genArrResponse(), 200);
      } else {
        //$fdr->setTxValue('DML komutu çalıştırılırken hata oluştu. Parametreler: ' . json_encode($arrCliArgs));
      }

      //$fdr->setTxValue('DML komutu çalıştırıldı. Parametreler: ' . json_encode($arrCliArgs));
      return $this->respond($fdr->genArrResponse(), 200);
    }


  }// end-execCmd

  public function test1()
  {
    //$ocgAppConfig = new OcgCLogger
    //FiAppConfig::$fiConfig->getProfile()
    $fiPdo = FiPdo::buiWithProfile("");

    $fiQuery = new FiQuery();
    $sql = "SELECT * FROM seta";
    $fiQuery->setSql($sql);

    $fdr = $fiPdo->selectFkb($fiQuery);

    return $this->respond(['message' => 'API Test is working (test1)', 'data' => print_r($fdr, true)]);
  }
}
