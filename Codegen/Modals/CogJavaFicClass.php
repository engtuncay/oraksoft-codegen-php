<?php

namespace Codegen\Modals;

use Codegen\FiMetas\App\FimFiColClassTempAreas;
use Engtuncay\Phputils8\FiCores\FiBool;
use Engtuncay\Phputils8\FiCores\FiStrbui;
use Engtuncay\Phputils8\FiCores\FiString;
use Engtuncay\Phputils8\FiCols\FicFiCol;
use Engtuncay\Phputils8\FiCols\FicValue;
use Engtuncay\Phputils8\FiCores\FiTemplate;
use Engtuncay\Phputils8\FiDtos\Fkb;
use Engtuncay\Phputils8\FiDtos\FkbList;
use Engtuncay\Phputils8\FiMetas\FimFiCodeTemp;
use Engtuncay\Phputils8\FiMetas\FimFiCol;
use Engtuncay\Phputils8\FiMetas\FimFtFieldType;
use Engtuncay\Phputils8\FiMetas\FimQcFieldType;
use Engtuncay\Phputils8\FiMetas\FimQcSpecFields;

class CogJavaFicClass implements ICogGenClassCode
{
  public function genClassCode(FkbList $fkbList): string
  {
    $iCogSpecs = $this->getCogSpecs(); // 

    // if (FiCollection.isEmpty(fiCols)) return;
    $sbClassContent = new FiStrbui();

    // int
    // $index = 0;

    $sbFiColMethodsFull = new FiStrbui();

    // content'ler (contentler şablonun içerisindeki content alanın yerleştirilecek içerik)
    // $sbGetTableColsContent = new FiStrbui();
    // $sbGetTableColsTransContent = new FiStrbui();
    $sbGetFclDtoContent = new FiStrbui();
    $sbGetFkfAllMethodContent = new FiStrbui();
    $sbGetFkfDefsMethodContent = new FiStrbui();

    // Deps
    // $sbFiColAddDescDetail = new FiStrbui();

    /** @var Fkb|null $fkbClassComm */
    $fkbClassComm = null;

    /**
     * Alan Döngüsü
     * 
     * @var Fkb $fkbItem
     */
    foreach ($fkbList as $fkbItem) {

      // String
      $fcTxFieldName = $fkbItem->getFimValue(FimFiCol::fcTxFieldName());
      if (FiString::isEmpty($fcTxFieldName)) continue;

      if (FiString::startWith($fcTxFieldName, "tfc")) {
        if ($fcTxFieldName == FimFtFieldType::tfcTxCodeComm()->ftTxValue) {
          $fkbClassComm = $fkbItem;
        }
        continue;
      }

      
      $this->processFiColsMethods($sbFiColMethodsFull, $fkbItem);
      //$this->processGetTableColsContent($sbGetTableColsContent, $fkbItem);
      //$this->processGetTableColsTransContent($sbGetTableColsTransContent, $fkbItem);
      //$this->processGetFkfDefsContent($sbGetFkfDefsMethodContent, $fkbItem);
      //$this->processGetFclDtoContent($sbGetFclDtoContent, $fkbItem);

      // fkfAll Metod Content
      $txStMethodName = trim($iCogSpecs->checkMethodNameStd($fcTxFieldName));
      $sbGetFkfAllMethodContent->append("fkf.addFic({$txStMethodName}());\n");

      //$index++;
    }

    // String
    // $txGetTableColsMetFull = FiTemplate::replaceParams($this->getTempGetTableColsMet(), Fkb::bui()->buiPut("ficListBody", $sbGetTableColsContent->toString()));

    // String
    // $txGetTableColsTransMetFull = FiTemplate::replaceParams($this->getTempGetTableColsTransMet(), Fkb::bui()->buiPut("ficListBodyTrans", $sbGetTableColsTransContent->toString()));

    $txGetFkfAllMetFull = FiTemplate::replaceParams($this->getTempGetFkfAllMet(), Fkb::bui()->buiPut("getFkbFieldsAllContent", $sbGetFkfAllMethodContent->toString()));

    // String
    $txGetFclDtoMetFull = FiTemplate::replaceParams($this->getTempGetFclDtoMet(), Fkb::bui()->buiPut(CgbUtilsName::getMetNameGetFclDto(), $sbGetFclDtoContent->toString()));

    $txGetFkfDefsMetFull = FiTemplate::replaceParams(
      $this->getTempGetFkfDefsMethod(),
      Fkb::bui()->buiPut("getFkbDdFields", $sbGetFkfDefsMethodContent->toString())
    );

    //$txResGenTableColsMethodExtra = FiTemplate::replaceParams($tempGenFiColsExt, Fkb::bui()->buiPut("ficListBodyExtra", $sbFclListBodyExtra->toString()));
    //$tempGenFiColsExt = $iCogSpecsFiCol->getTemplateFiColsExtraListMethod();

    $sbClassContent->append("\n");
    // $sbClassContent->append($txGetTableColsMetFull);
    // $sbClassContent->append("\n\n");
    // $sbClassContent->append($txGetTableColsTransMetFull);
    // $sbClassContent->append("\n\n");
    $sbClassContent->append($sbFiColMethodsFull->toString());
    $sbClassContent->append("\n");
    $sbClassContent->append($txGetFkfAllMetFull);
    $sbClassContent->append("\n\n");
    // $sbClassContent->append($txGetFclDtoMetFull);
    // $sbClassContent->append("\n\n");
    // $sbClassContent->append($txGetFkfDefsMetFull);
    
    //$sbClassBody->append("\n")->append($txResGenTableColsMethodExtra)->append("\n");

    // Class Şablonu Uygulaması
    $classPref = "Fic";
    
    // String
    $txEntityName = $fkbList->get(0)?->getValueByFiCol(FicFiCol::fcTxEntityName());
    $txTablePrefix = $fkbList->get(0)?->getValueByFiCol(FicFiCol::fcTxPrefix());
    //fikeysExcelFiCols.get(0).getTosOrEmpty(FiColsMetaTable.fcTxEntityName());

    //
    $fkbParamsMain = new Fkb();
    $fkbParamsMain->addFim(FimFiCodeTemp::classPref(), $classPref);
    $fkbParamsMain->addFim(FimFiCodeTemp::entityName(), $iCogSpecs->checkClassNameStd($txEntityName));
    $fkbParamsMain->addFim(FimFiCodeTemp::tableName(), $txEntityName);
    $fkbParamsMain->addFim(FimFiCodeTemp::tablePrefix(), $txTablePrefix);
    $fkbParamsMain->addFim(FimFiCodeTemp::classContent(), $sbClassContent->toString());
    // $fkbParamsMain->addFim(FimFiCodeTemp::classBlockExtra(), $sbClassBodyExtra->toString());
    // $fkbParamsMain->add("addFieldDescDetail", $sbFiColAddDescDetail->toString());

    // $sbExtra = $this->genClassBlockExtra($iCogSpecs, $fkbList);
    // $fkbParamsMain->addFim(FimFiCodeTemp::classBlockExtra(),  $sbExtra->toString());

    $txClassFull = FiTemplate::replaceParams($this->getTempFicClass(), $fkbParamsMain);

    return $txClassFull;
  }

  /**
   * İlgili alanın FiCol Metod İçeriğini üreten metod
   * 
   * @param Fkb $fkbItem 
   * @return FiStrbui 
   */
  public function processFiColMethodContent(Fkb $fkbItem): FiStrbui
  {
    $cogJavaFecClass = new CogJavaFecClass();
    return $cogJavaFecClass->processFiColMethodContent($fkbItem);
  }


  /**
   * FicEntity Class -> FiCols
   *
   * @return string
   */
  public function getTempFicClass(): string
  {

    //$txKeyClassBloEx = FimFiCodeTemp::classBlockExtra()->getTxKey();
    //$txKeyClassContent = FimFiCodeTemp::classContent()->getTxKey();

    //String
    $templateMain = <<<EOD

import ozpasyazilim.utils.table.FiCol;
import ozpasyazilim.utils.table.FicList;
import ozpasyazilim.utils.datatypes.Fkf;
import ozpasyazilim.utils.fidborm.AbsFecTable;

// fic __ver4
public class {{classPref}}{{entityName}}
{

{{classContent}}

}
EOD;

    return $templateMain;
  }

  // 
  public function getTempFiColMethod(): string
  {
    return <<<EOD
public static FiCol {{fieldMethodName}}()
{
  FiCol fiCol = new FiCol("{{fieldName}}");
{{colMethodBody}}
  return fiCol;
}
EOD;
  }


  /**
   * @param FiStrbui $sbFclListBody
   * @param Fkb $fkbItem
   * @return void
   */
  public function processGetTableColsContent(FiStrbui $sbFclListBody, Fkb $fkbItem): void
  {
    $fcBoTransient = FicValue::toBool($fkbItem->getValueByFiCol(FicFiCol::fcBoTransient()));

    if ($fcBoTransient === true) {
      return;
    }

    $iCogSpecs = $this->getCogSpecs();
    $fieldName = $fkbItem->getValueByFiCol(FicFiCol::fcTxFieldName());
    $methodName = $iCogSpecs->checkMethodNameStd($fieldName);
    $sbFclListBody->append("ficList.add($methodName());\n");
  }

  /**
   * 
   * @param FiStrbui $sbContent
   * @param Fkb $fkbItem
   * @return void
   */
  public function processGetTableColsTransContent(FiStrbui $sbContent, Fkb $fkbItem): void
  {
    $fcBoTransient = FicValue::toBool($fkbItem->getValueByFiCol(FicFiCol::fcBoTransient()));

    if (!$fcBoTransient === true) {
      return;
    }

    $iCogSpecs = $this->getCogSpecs();

    $fieldName = $fkbItem->getValueByFiCol(FicFiCol::fcTxFieldName());
    $methodName = $iCogSpecs->checkMethodNameStd($fieldName);
    $sbContent->append("ficList.add($methodName());\n");
  }

  public function getTempGetFkfAllMet()
  {

    $txMethodName = CgbUtilsName::getMetNameGetFkfAll();
    $cogSpecs = new CogSpecsJava();
    $stdTxMethodName = $cogSpecs->checkMethodNameStd($txMethodName);

    return <<<EOD
public Fkf {$stdTxMethodName}(){

  Fkf fkf = new Fkf();
  
{{getFkbFieldsAllContent}}
  return fkf;
}
EOD;
  }

  public function getTempGetFkfDefsMethod()
  {

    $txMethodName = CgbUtilsName::getMetNameGetFkfDefs();

    $cogSpecs = new CogSpecsJava();
    $stdTxMethodName = $cogSpecs->checkMethodNameStd($txMethodName);

    $keyGetFkbDdFields = FimFiColClassTempAreas::getFkbDdFields()->getTxKey();

    return <<<EOD
public Fkf {$stdTxMethodName}(){

  Fkf fkf = new Fkf();
  
{{{$keyGetFkbDdFields}}}
  return fkf;
}
EOD;
  }

  /**
   * getFkfDto metod şablonu
   * 
   * @return string 
   */
  public function getTempGetFkfDtoMet()
  {

    $txMethodName = CgbUtilsName::getMetNameGetFkfDto();

    $cogSpecs = new CogSpecsJava();
    $stdTxMethodName = $cogSpecs->checkMethodNameStd($txMethodName);

    $keyMethodContent = FimFiColClassTempAreas::getFkfDto()->getTxKey();

    return <<<EOD
public Fkf {$stdTxMethodName}(){

  Fkf fkf = new Fkf();
  
{{{$keyMethodContent}}}
  return fkf;
}
EOD;
  }

  public function getTempGetFclDtoMet()
  {
    $txMethodName = CgbUtilsName::getMetNameGetFclDto();

    $cogSpecs = $this->getCogSpecs();
    $stdTxMethodName = $cogSpecs->checkMethodNameStd($txMethodName);

    $keyMethodContent = CgbUtilsName::getMetNameGetFclDto(); //& "content"; //FimFiColClassTempAreas::getFkfDto()->getTxKey();

    return <<<EOD
public FicList {$stdTxMethodName}(){

  FicList ficList = new FicList();

  // cols
{{{$keyMethodContent}}}
  return ficList;
}
EOD;
  }

  public function processFiColsMethods(FiStrbui $sbContent, Fkb  $fkbItem): void
  {
    $iCogSpecs = $this->getCogSpecs(); // 

    $fcTxFieldName = $fkbItem->getFimValue(FimFiCol::fcTxFieldName());
    $fcTxFieldName = trim($fcTxFieldName);

    /**
     * Alanların FiCol Metod İçeriği (özellikleri tanımlanır)
     */
    $sbFiColMethodContent = $this->processFiColMethodContent($fkbItem);

    $fcTxHeader = FiString::orEmpty($fkbItem->getValueByFiCol(FicFiCol::fcTxHeader()));

    //Fkb
    $fkbFicMetParams = new Fkb();

    //fkbFiColMethodBody.add("fieldMethodName", FiString.capitalizeFirstLetter(fieldName));
    $fkbFicMetParams->addFim(FimFiCodeTemp::fieldMethodName(), $iCogSpecs->checkMethodNameStd($fcTxFieldName));
    $fkbFicMetParams->addFim(FimFiCodeTemp::fieldName(), $fcTxFieldName);
    $fkbFicMetParams->addFim(FimFiCodeTemp::fieldHeader(), $fcTxHeader);
    $fkbFicMetParams->addFim(FimFiCodeTemp::colMethodBody(), $sbFiColMethodContent->toString());

    $tempFiColMethod = $this->getTempFiColMethod();

    /**
     * @var string $txFiColMethod
     */
    $txFiColMethod = FiTemplate::replaceParams($tempFiColMethod, $fkbFicMetParams);

    $sbContent->append($txFiColMethod)->append("\n\n");
  }

  public function getCogSpecs()
  {
    return new CogSpecsJava();
  }
}
