<?php
if (session_id() == "") session_start(); // Init session data
ob_start(); // Turn on output buffering
?>
<?php include_once "ewcfg14.php" ?>
<?php include_once ((EW_USE_ADODB) ? "adodb5/adodb.inc.php" : "ewmysql14.php") ?>
<?php include_once "phpfn14.php" ?>
<?php include_once "m_usersinfo.php" ?>
<?php include_once "userfn14.php" ?>
<?php

//
// Page class
//

$m_users_list = NULL; // Initialize page object first

class cm_users_list extends cm_users {

	// Page ID
	var $PageID = 'list';

	// Project ID
	var $ProjectID = '{8F16C616-6AD2-4381-B7F6-A784BA58350F}';

	// Table name
	var $TableName = 'm_users';

	// Page object name
	var $PageObjName = 'm_users_list';

	// Grid form hidden field names
	var $FormName = 'fm_userslist';
	var $FormActionName = 'k_action';
	var $FormKeyName = 'k_key';
	var $FormOldKeyName = 'k_oldkey';
	var $FormBlankRowName = 'k_blankrow';
	var $FormKeyCountName = 'key_count';

	// Page headings
	var $Heading = '';
	var $Subheading = '';

	// Page heading
	function PageHeading() {
		global $Language;
		if ($this->Heading <> "")
			return $this->Heading;
		if (method_exists($this, "TableCaption"))
			return $this->TableCaption();
		return "";
	}

	// Page subheading
	function PageSubheading() {
		global $Language;
		if ($this->Subheading <> "")
			return $this->Subheading;
		if ($this->TableName)
			return $Language->Phrase($this->PageID);
		return "";
	}

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		if ($this->UseTokenInUrl) $PageUrl .= "t=" . $this->TableVar . "&"; // Add page token
		return $PageUrl;
	}

	// Page URLs
	var $AddUrl;
	var $EditUrl;
	var $CopyUrl;
	var $DeleteUrl;
	var $ViewUrl;
	var $ListUrl;

	// Export URLs
	var $ExportPrintUrl;
	var $ExportHtmlUrl;
	var $ExportExcelUrl;
	var $ExportWordUrl;
	var $ExportXmlUrl;
	var $ExportCsvUrl;
	var $ExportPdfUrl;

	// Custom export
	var $ExportExcelCustom = FALSE;
	var $ExportWordCustom = FALSE;
	var $ExportPdfCustom = FALSE;
	var $ExportEmailCustom = FALSE;

	// Update URLs
	var $InlineAddUrl;
	var $InlineCopyUrl;
	var $InlineEditUrl;
	var $GridAddUrl;
	var $GridEditUrl;
	var $MultiDeleteUrl;
	var $MultiUpdateUrl;

	// Message
	function getMessage() {
		return @$_SESSION[EW_SESSION_MESSAGE];
	}

	function setMessage($v) {
		ew_AddMessage($_SESSION[EW_SESSION_MESSAGE], $v);
	}

	function getFailureMessage() {
		return @$_SESSION[EW_SESSION_FAILURE_MESSAGE];
	}

	function setFailureMessage($v) {
		ew_AddMessage($_SESSION[EW_SESSION_FAILURE_MESSAGE], $v);
	}

	function getSuccessMessage() {
		return @$_SESSION[EW_SESSION_SUCCESS_MESSAGE];
	}

	function setSuccessMessage($v) {
		ew_AddMessage($_SESSION[EW_SESSION_SUCCESS_MESSAGE], $v);
	}

	function getWarningMessage() {
		return @$_SESSION[EW_SESSION_WARNING_MESSAGE];
	}

	function setWarningMessage($v) {
		ew_AddMessage($_SESSION[EW_SESSION_WARNING_MESSAGE], $v);
	}

	// Methods to clear message
	function ClearMessage() {
		$_SESSION[EW_SESSION_MESSAGE] = "";
	}

	function ClearFailureMessage() {
		$_SESSION[EW_SESSION_FAILURE_MESSAGE] = "";
	}

	function ClearSuccessMessage() {
		$_SESSION[EW_SESSION_SUCCESS_MESSAGE] = "";
	}

	function ClearWarningMessage() {
		$_SESSION[EW_SESSION_WARNING_MESSAGE] = "";
	}

	function ClearMessages() {
		$_SESSION[EW_SESSION_MESSAGE] = "";
		$_SESSION[EW_SESSION_FAILURE_MESSAGE] = "";
		$_SESSION[EW_SESSION_SUCCESS_MESSAGE] = "";
		$_SESSION[EW_SESSION_WARNING_MESSAGE] = "";
	}

	// Show message
	function ShowMessage() {
		$hidden = FALSE;
		$html = "";

		// Message
		$sMessage = $this->getMessage();
		if (method_exists($this, "Message_Showing"))
			$this->Message_Showing($sMessage, "");
		if ($sMessage <> "") { // Message in Session, display
			if (!$hidden)
				$sMessage = "<button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button>" . $sMessage;
			$html .= "<div class=\"alert alert-info ewInfo\">" . $sMessage . "</div>";
			$_SESSION[EW_SESSION_MESSAGE] = ""; // Clear message in Session
		}

		// Warning message
		$sWarningMessage = $this->getWarningMessage();
		if (method_exists($this, "Message_Showing"))
			$this->Message_Showing($sWarningMessage, "warning");
		if ($sWarningMessage <> "") { // Message in Session, display
			if (!$hidden)
				$sWarningMessage = "<button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button>" . $sWarningMessage;
			$html .= "<div class=\"alert alert-warning ewWarning\">" . $sWarningMessage . "</div>";
			$_SESSION[EW_SESSION_WARNING_MESSAGE] = ""; // Clear message in Session
		}

		// Success message
		$sSuccessMessage = $this->getSuccessMessage();
		if (method_exists($this, "Message_Showing"))
			$this->Message_Showing($sSuccessMessage, "success");
		if ($sSuccessMessage <> "") { // Message in Session, display
			if (!$hidden)
				$sSuccessMessage = "<button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button>" . $sSuccessMessage;
			$html .= "<div class=\"alert alert-success ewSuccess\">" . $sSuccessMessage . "</div>";
			$_SESSION[EW_SESSION_SUCCESS_MESSAGE] = ""; // Clear message in Session
		}

		// Failure message
		$sErrorMessage = $this->getFailureMessage();
		if (method_exists($this, "Message_Showing"))
			$this->Message_Showing($sErrorMessage, "failure");
		if ($sErrorMessage <> "") { // Message in Session, display
			if (!$hidden)
				$sErrorMessage = "<button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button>" . $sErrorMessage;
			$html .= "<div class=\"alert alert-danger ewError\">" . $sErrorMessage . "</div>";
			$_SESSION[EW_SESSION_FAILURE_MESSAGE] = ""; // Clear message in Session
		}
		echo "<div class=\"ewMessageDialog\"" . (($hidden) ? " style=\"display: none;\"" : "") . ">" . $html . "</div>";
	}
	var $PageHeader;
	var $PageFooter;

	// Show Page Header
	function ShowPageHeader() {
		$sHeader = $this->PageHeader;
		$this->Page_DataRendering($sHeader);
		if ($sHeader <> "") { // Header exists, display
			echo "<p>" . $sHeader . "</p>";
		}
	}

	// Show Page Footer
	function ShowPageFooter() {
		$sFooter = $this->PageFooter;
		$this->Page_DataRendered($sFooter);
		if ($sFooter <> "") { // Footer exists, display
			echo "<p>" . $sFooter . "</p>";
		}
	}

	// Validate page request
	function IsPageRequest() {
		global $objForm;
		if ($this->UseTokenInUrl) {
			if ($objForm)
				return ($this->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($this->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}
	var $Token = "";
	var $TokenTimeout = 0;
	var $CheckToken = EW_CHECK_TOKEN;
	var $CheckTokenFn = "ew_CheckToken";
	var $CreateTokenFn = "ew_CreateToken";

	// Valid Post
	function ValidPost() {
		if (!$this->CheckToken || !ew_IsPost())
			return TRUE;
		if (!isset($_POST[EW_TOKEN_NAME]))
			return FALSE;
		$fn = $this->CheckTokenFn;
		if (is_callable($fn))
			return $fn($_POST[EW_TOKEN_NAME], $this->TokenTimeout);
		return FALSE;
	}

	// Create Token
	function CreateToken() {
		global $gsToken;
		if ($this->CheckToken) {
			$fn = $this->CreateTokenFn;
			if ($this->Token == "" && is_callable($fn)) // Create token
				$this->Token = $fn();
			$gsToken = $this->Token; // Save to global variable
		}
	}

	//
	// Page class constructor
	//
	function __construct() {
		global $conn, $Language;
		$GLOBALS["Page"] = &$this;
		$this->TokenTimeout = ew_SessionTimeoutTime();

		// Language object
		if (!isset($Language)) $Language = new cLanguage();

		// Parent constuctor
		parent::__construct();

		// Table object (m_users)
		if (!isset($GLOBALS["m_users"]) || get_class($GLOBALS["m_users"]) == "cm_users") {
			$GLOBALS["m_users"] = &$this;
			$GLOBALS["Table"] = &$GLOBALS["m_users"];
		}

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->ExportPdfUrl = $this->PageUrl() . "export=pdf";
		$this->AddUrl = "m_usersadd.php";
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "m_usersdelete.php";
		$this->MultiUpdateUrl = "m_usersupdate.php";

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'm_users', TRUE);

		// Start timer
		if (!isset($GLOBALS["gTimer"]))
			$GLOBALS["gTimer"] = new cTimer();

		// Debug message
		ew_LoadDebugMsg();

		// Open connection
		if (!isset($conn))
			$conn = ew_Connect($this->DBID);

		// List options
		$this->ListOptions = new cListOptions();
		$this->ListOptions->TableVar = $this->TableVar;

		// Export options
		$this->ExportOptions = new cListOptions();
		$this->ExportOptions->Tag = "div";
		$this->ExportOptions->TagClassName = "ewExportOption";

		// Other options
		$this->OtherOptions['addedit'] = new cListOptions();
		$this->OtherOptions['addedit']->Tag = "div";
		$this->OtherOptions['addedit']->TagClassName = "ewAddEditOption";
		$this->OtherOptions['detail'] = new cListOptions();
		$this->OtherOptions['detail']->Tag = "div";
		$this->OtherOptions['detail']->TagClassName = "ewDetailOption";
		$this->OtherOptions['action'] = new cListOptions();
		$this->OtherOptions['action']->Tag = "div";
		$this->OtherOptions['action']->TagClassName = "ewActionOption";

		// Filter options
		$this->FilterOptions = new cListOptions();
		$this->FilterOptions->Tag = "div";
		$this->FilterOptions->TagClassName = "ewFilterOption fm_userslistsrch";

		// List actions
		$this->ListActions = new cListActions();
	}

	//
	//  Page_Init
	//
	function Page_Init() {
		global $gsExport, $gsCustomExport, $gsExportFile, $UserProfile, $Language, $Security, $objForm;
		$this->CurrentAction = (@$_GET["a"] <> "") ? $_GET["a"] : @$_POST["a_list"]; // Set up current action

		// Get grid add count
		$gridaddcnt = @$_GET[EW_TABLE_GRID_ADD_ROW_COUNT];
		if (is_numeric($gridaddcnt) && $gridaddcnt > 0)
			$this->GridAddRowCount = $gridaddcnt;

		// Set up list options
		$this->SetupListOptions();
		$this->USER_ID->SetVisibility();
		$this->USER_NAME->SetVisibility();
		$this->PASSWD->SetVisibility();
		$this->_EMAIL->SetVisibility();
		$this->IS_ACTIVE->SetVisibility();
		$this->USER_LEVEL->SetVisibility();
		$this->SESSION_ID->SetVisibility();
		$this->LAST_LOGIN->SetVisibility();
		$this->LAST_LOGOUT->SetVisibility();
		$this->DEVICE_ID->SetVisibility();
		$this->INFO->SetVisibility();

		// Global Page Loading event (in userfn*.php)
		Page_Loading();

		// Page Load event
		$this->Page_Load();

		// Check token
		if (!$this->ValidPost()) {
			echo $Language->Phrase("InvalidPostRequest");
			$this->Page_Terminate();
			exit();
		}

		// Process auto fill
		if (@$_POST["ajax"] == "autofill") {
			$results = $this->GetAutoFill(@$_POST["name"], @$_POST["q"]);
			if ($results) {

				// Clean output buffer
				if (!EW_DEBUG_ENABLED && ob_get_length())
					ob_end_clean();
				echo $results;
				$this->Page_Terminate();
				exit();
			}
		}

		// Create Token
		$this->CreateToken();

		// Setup other options
		$this->SetupOtherOptions();

		// Set up custom action (compatible with old version)
		foreach ($this->CustomActions as $name => $action)
			$this->ListActions->Add($name, $action);

		// Show checkbox column if multiple action
		foreach ($this->ListActions->Items as $listaction) {
			if ($listaction->Select == EW_ACTION_MULTIPLE && $listaction->Allow) {
				$this->ListOptions->Items["checkbox"]->Visible = TRUE;
				break;
			}
		}
	}

	//
	// Page_Terminate
	//
	function Page_Terminate($url = "") {
		global $gsExportFile, $gTmpImages;

		// Page Unload event
		$this->Page_Unload();

		// Global Page Unloaded event (in userfn*.php)
		Page_Unloaded();

		// Export
		global $EW_EXPORT, $m_users;
		if ($this->CustomExport <> "" && $this->CustomExport == $this->Export && array_key_exists($this->CustomExport, $EW_EXPORT)) {
				$sContent = ob_get_contents();
			if ($gsExportFile == "") $gsExportFile = $this->TableVar;
			$class = $EW_EXPORT[$this->CustomExport];
			if (class_exists($class)) {
				$doc = new $class($m_users);
				$doc->Text = $sContent;
				if ($this->Export == "email")
					echo $this->ExportEmail($doc->Text);
				else
					$doc->Export();
				ew_DeleteTmpImages(); // Delete temp images
				exit();
			}
		}
		$this->Page_Redirecting($url);

		// Close connection
		ew_CloseConn();

		// Go to URL if specified
		if ($url <> "") {
			if (!EW_DEBUG_ENABLED && ob_get_length())
				ob_end_clean();
			ew_SaveDebugMsg();
			header("Location: " . $url);
		}
		exit();
	}

	// Class variables
	var $ListOptions; // List options
	var $ExportOptions; // Export options
	var $SearchOptions; // Search options
	var $OtherOptions = array(); // Other options
	var $FilterOptions; // Filter options
	var $ListActions; // List actions
	var $SelectedCount = 0;
	var $SelectedIndex = 0;
	var $DisplayRecs = 20;
	var $StartRec;
	var $StopRec;
	var $TotalRecs = 0;
	var $RecRange = 10;
	var $Pager;
	var $AutoHidePager = EW_AUTO_HIDE_PAGER;
	var $AutoHidePageSizeSelector = EW_AUTO_HIDE_PAGE_SIZE_SELECTOR;
	var $DefaultSearchWhere = ""; // Default search WHERE clause
	var $SearchWhere = ""; // Search WHERE clause
	var $RecCnt = 0; // Record count
	var $EditRowCnt;
	var $StartRowCnt = 1;
	var $RowCnt = 0;
	var $Attrs = array(); // Row attributes and cell attributes
	var $RowIndex = 0; // Row index
	var $KeyCount = 0; // Key count
	var $RowAction = ""; // Row action
	var $RowOldKey = ""; // Row old key (for copy)
	var $RecPerRow = 0;
	var $MultiColumnClass;
	var $MultiColumnEditClass = "col-sm-12";
	var $MultiColumnCnt = 12;
	var $MultiColumnEditCnt = 12;
	var $GridCnt = 0;
	var $ColCnt = 0;
	var $DbMasterFilter = ""; // Master filter
	var $DbDetailFilter = ""; // Detail filter
	var $MasterRecordExists;
	var $MultiSelectKey;
	var $Command;
	var $RestoreSearch = FALSE;
	var $DetailPages;
	var $Recordset;
	var $OldRecordset;

	//
	// Page main
	//
	function Page_Main() {
		global $objForm, $Language, $gsFormError, $gsSearchError, $Security, $EW_EXPORT;

		// Search filters
		$sSrchAdvanced = ""; // Advanced search filter
		$sSrchBasic = ""; // Basic search filter
		$sFilter = "";

		// Get command
		$this->Command = strtolower(@$_GET["cmd"]);
		if ($this->IsPageRequest()) { // Validate request

			// Process list action first
			if ($this->ProcessListAction()) // Ajax request
				$this->Page_Terminate();

			// Handle reset command
			$this->ResetCmd();

			// Set up Breadcrumb
			if ($this->Export == "")
				$this->SetupBreadcrumb();

			// Hide list options
			if ($this->Export <> "") {
				$this->ListOptions->HideAllOptions(array("sequence"));
				$this->ListOptions->UseDropDownButton = FALSE; // Disable drop down button
				$this->ListOptions->UseButtonGroup = FALSE; // Disable button group
			} elseif ($this->CurrentAction == "gridadd" || $this->CurrentAction == "gridedit") {
				$this->ListOptions->HideAllOptions();
				$this->ListOptions->UseDropDownButton = FALSE; // Disable drop down button
				$this->ListOptions->UseButtonGroup = FALSE; // Disable button group
			}

			// Hide options
			if ($this->Export <> "" || $this->CurrentAction <> "") {
				$this->ExportOptions->HideAllOptions();
				$this->FilterOptions->HideAllOptions();
			}

			// Hide other options
			if ($this->Export <> "") {
				foreach ($this->OtherOptions as &$option)
					$option->HideAllOptions();
			}

			// Get default search criteria
			ew_AddFilter($this->DefaultSearchWhere, $this->BasicSearchWhere(TRUE));

			// Get basic search values
			$this->LoadBasicSearchValues();

			// Process filter list
			$this->ProcessFilterList();

			// Restore search parms from Session if not searching / reset / export
			if (($this->Export <> "" || $this->Command <> "search" && $this->Command <> "reset" && $this->Command <> "resetall") && $this->Command <> "json" && $this->CheckSearchParms())
				$this->RestoreSearchParms();

			// Call Recordset SearchValidated event
			$this->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetupSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();
		}

		// Restore display records
		if ($this->Command <> "json" && $this->getRecordsPerPage() <> "") {
			$this->DisplayRecs = $this->getRecordsPerPage(); // Restore from Session
		} else {
			$this->DisplayRecs = 20; // Load default
		}

		// Load Sorting Order
		if ($this->Command <> "json")
			$this->LoadSortOrder();

		// Load search default if no existing search criteria
		if (!$this->CheckSearchParms()) {

			// Load basic search from default
			$this->BasicSearch->LoadDefault();
			if ($this->BasicSearch->Keyword != "")
				$sSrchBasic = $this->BasicSearchWhere();
		}

		// Build search criteria
		ew_AddFilter($this->SearchWhere, $sSrchAdvanced);
		ew_AddFilter($this->SearchWhere, $sSrchBasic);

		// Call Recordset_Searching event
		$this->Recordset_Searching($this->SearchWhere);

		// Save search criteria
		if ($this->Command == "search" && !$this->RestoreSearch) {
			$this->setSearchWhere($this->SearchWhere); // Save to Session
			$this->StartRec = 1; // Reset start record counter
			$this->setStartRecordNumber($this->StartRec);
		} elseif ($this->Command <> "json") {
			$this->SearchWhere = $this->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		ew_AddFilter($sFilter, $this->DbDetailFilter);
		ew_AddFilter($sFilter, $this->SearchWhere);

		// Set up filter
		if ($this->Command == "json") {
			$this->UseSessionForListSQL = FALSE; // Do not use session for ListSQL
			$this->CurrentFilter = $sFilter;
		} else {
			$this->setSessionWhere($sFilter);
			$this->CurrentFilter = "";
		}

		// Load record count first
		if (!$this->IsAddOrEdit()) {
			$bSelectLimit = $this->UseSelectLimit;
			if ($bSelectLimit) {
				$this->TotalRecs = $this->ListRecordCount();
			} else {
				if ($this->Recordset = $this->LoadRecordset())
					$this->TotalRecs = $this->Recordset->RecordCount();
			}
		}

		// Search options
		$this->SetupSearchOptions();
	}

	// Build filter for all keys
	function BuildKeyFilter() {
		global $objForm;
		$sWrkFilter = "";

		// Update row index and get row key
		$rowindex = 1;
		$objForm->Index = $rowindex;
		$sThisKey = strval($objForm->GetValue($this->FormKeyName));
		while ($sThisKey <> "") {
			if ($this->SetupKeyValues($sThisKey)) {
				$sFilter = $this->KeyFilter();
				if ($sWrkFilter <> "") $sWrkFilter .= " OR ";
				$sWrkFilter .= $sFilter;
			} else {
				$sWrkFilter = "0=1";
				break;
			}

			// Update row index and get row key
			$rowindex++; // Next row
			$objForm->Index = $rowindex;
			$sThisKey = strval($objForm->GetValue($this->FormKeyName));
		}
		return $sWrkFilter;
	}

	// Set up key values
	function SetupKeyValues($key) {
		$arrKeyFlds = explode($GLOBALS["EW_COMPOSITE_KEY_SEPARATOR"], $key);
		if (count($arrKeyFlds) >= 0) {
		}
		return TRUE;
	}

	// Get list of filters
	function GetFilterList() {
		global $UserProfile;

		// Initialize
		$sFilterList = "";
		$sSavedFilterList = "";

		// Load server side filters
		if (EW_SEARCH_FILTER_OPTION == "Server" && isset($UserProfile))
			$sSavedFilterList = $UserProfile->GetSearchFilters(CurrentUserName(), "fm_userslistsrch");
		$sFilterList = ew_Concat($sFilterList, $this->USER_ID->AdvancedSearch->ToJson(), ","); // Field USER_ID
		$sFilterList = ew_Concat($sFilterList, $this->USER_NAME->AdvancedSearch->ToJson(), ","); // Field USER_NAME
		$sFilterList = ew_Concat($sFilterList, $this->PASSWD->AdvancedSearch->ToJson(), ","); // Field PASSWD
		$sFilterList = ew_Concat($sFilterList, $this->_EMAIL->AdvancedSearch->ToJson(), ","); // Field EMAIL
		$sFilterList = ew_Concat($sFilterList, $this->IS_ACTIVE->AdvancedSearch->ToJson(), ","); // Field IS_ACTIVE
		$sFilterList = ew_Concat($sFilterList, $this->USER_LEVEL->AdvancedSearch->ToJson(), ","); // Field USER_LEVEL
		$sFilterList = ew_Concat($sFilterList, $this->PROFILE->AdvancedSearch->ToJson(), ","); // Field PROFILE
		$sFilterList = ew_Concat($sFilterList, $this->SESSION_ID->AdvancedSearch->ToJson(), ","); // Field SESSION_ID
		$sFilterList = ew_Concat($sFilterList, $this->LAST_LOGIN->AdvancedSearch->ToJson(), ","); // Field LAST_LOGIN
		$sFilterList = ew_Concat($sFilterList, $this->LAST_LOGOUT->AdvancedSearch->ToJson(), ","); // Field LAST_LOGOUT
		$sFilterList = ew_Concat($sFilterList, $this->DEVICE_ID->AdvancedSearch->ToJson(), ","); // Field DEVICE_ID
		$sFilterList = ew_Concat($sFilterList, $this->INFO->AdvancedSearch->ToJson(), ","); // Field INFO
		if ($this->BasicSearch->Keyword <> "") {
			$sWrk = "\"" . EW_TABLE_BASIC_SEARCH . "\":\"" . ew_JsEncode2($this->BasicSearch->Keyword) . "\",\"" . EW_TABLE_BASIC_SEARCH_TYPE . "\":\"" . ew_JsEncode2($this->BasicSearch->Type) . "\"";
			$sFilterList = ew_Concat($sFilterList, $sWrk, ",");
		}
		$sFilterList = preg_replace('/,$/', "", $sFilterList);

		// Return filter list in json
		if ($sFilterList <> "")
			$sFilterList = "\"data\":{" . $sFilterList . "}";
		if ($sSavedFilterList <> "") {
			if ($sFilterList <> "")
				$sFilterList .= ",";
			$sFilterList .= "\"filters\":" . $sSavedFilterList;
		}
		return ($sFilterList <> "") ? "{" . $sFilterList . "}" : "null";
	}

	// Process filter list
	function ProcessFilterList() {
		global $UserProfile;
		if (@$_POST["ajax"] == "savefilters") { // Save filter request (Ajax)
			$filters = @$_POST["filters"];
			$UserProfile->SetSearchFilters(CurrentUserName(), "fm_userslistsrch", $filters);

			// Clean output buffer
			if (!EW_DEBUG_ENABLED && ob_get_length())
				ob_end_clean();
			echo ew_ArrayToJson(array(array("success" => TRUE))); // Success
			$this->Page_Terminate();
			exit();
		} elseif (@$_POST["cmd"] == "resetfilter") {
			$this->RestoreFilterList();
		}
	}

	// Restore list of filters
	function RestoreFilterList() {

		// Return if not reset filter
		if (@$_POST["cmd"] <> "resetfilter")
			return FALSE;
		$filter = json_decode(@$_POST["filter"], TRUE);
		$this->Command = "search";

		// Field USER_ID
		$this->USER_ID->AdvancedSearch->SearchValue = @$filter["x_USER_ID"];
		$this->USER_ID->AdvancedSearch->SearchOperator = @$filter["z_USER_ID"];
		$this->USER_ID->AdvancedSearch->SearchCondition = @$filter["v_USER_ID"];
		$this->USER_ID->AdvancedSearch->SearchValue2 = @$filter["y_USER_ID"];
		$this->USER_ID->AdvancedSearch->SearchOperator2 = @$filter["w_USER_ID"];
		$this->USER_ID->AdvancedSearch->Save();

		// Field USER_NAME
		$this->USER_NAME->AdvancedSearch->SearchValue = @$filter["x_USER_NAME"];
		$this->USER_NAME->AdvancedSearch->SearchOperator = @$filter["z_USER_NAME"];
		$this->USER_NAME->AdvancedSearch->SearchCondition = @$filter["v_USER_NAME"];
		$this->USER_NAME->AdvancedSearch->SearchValue2 = @$filter["y_USER_NAME"];
		$this->USER_NAME->AdvancedSearch->SearchOperator2 = @$filter["w_USER_NAME"];
		$this->USER_NAME->AdvancedSearch->Save();

		// Field PASSWD
		$this->PASSWD->AdvancedSearch->SearchValue = @$filter["x_PASSWD"];
		$this->PASSWD->AdvancedSearch->SearchOperator = @$filter["z_PASSWD"];
		$this->PASSWD->AdvancedSearch->SearchCondition = @$filter["v_PASSWD"];
		$this->PASSWD->AdvancedSearch->SearchValue2 = @$filter["y_PASSWD"];
		$this->PASSWD->AdvancedSearch->SearchOperator2 = @$filter["w_PASSWD"];
		$this->PASSWD->AdvancedSearch->Save();

		// Field EMAIL
		$this->_EMAIL->AdvancedSearch->SearchValue = @$filter["x__EMAIL"];
		$this->_EMAIL->AdvancedSearch->SearchOperator = @$filter["z__EMAIL"];
		$this->_EMAIL->AdvancedSearch->SearchCondition = @$filter["v__EMAIL"];
		$this->_EMAIL->AdvancedSearch->SearchValue2 = @$filter["y__EMAIL"];
		$this->_EMAIL->AdvancedSearch->SearchOperator2 = @$filter["w__EMAIL"];
		$this->_EMAIL->AdvancedSearch->Save();

		// Field IS_ACTIVE
		$this->IS_ACTIVE->AdvancedSearch->SearchValue = @$filter["x_IS_ACTIVE"];
		$this->IS_ACTIVE->AdvancedSearch->SearchOperator = @$filter["z_IS_ACTIVE"];
		$this->IS_ACTIVE->AdvancedSearch->SearchCondition = @$filter["v_IS_ACTIVE"];
		$this->IS_ACTIVE->AdvancedSearch->SearchValue2 = @$filter["y_IS_ACTIVE"];
		$this->IS_ACTIVE->AdvancedSearch->SearchOperator2 = @$filter["w_IS_ACTIVE"];
		$this->IS_ACTIVE->AdvancedSearch->Save();

		// Field USER_LEVEL
		$this->USER_LEVEL->AdvancedSearch->SearchValue = @$filter["x_USER_LEVEL"];
		$this->USER_LEVEL->AdvancedSearch->SearchOperator = @$filter["z_USER_LEVEL"];
		$this->USER_LEVEL->AdvancedSearch->SearchCondition = @$filter["v_USER_LEVEL"];
		$this->USER_LEVEL->AdvancedSearch->SearchValue2 = @$filter["y_USER_LEVEL"];
		$this->USER_LEVEL->AdvancedSearch->SearchOperator2 = @$filter["w_USER_LEVEL"];
		$this->USER_LEVEL->AdvancedSearch->Save();

		// Field PROFILE
		$this->PROFILE->AdvancedSearch->SearchValue = @$filter["x_PROFILE"];
		$this->PROFILE->AdvancedSearch->SearchOperator = @$filter["z_PROFILE"];
		$this->PROFILE->AdvancedSearch->SearchCondition = @$filter["v_PROFILE"];
		$this->PROFILE->AdvancedSearch->SearchValue2 = @$filter["y_PROFILE"];
		$this->PROFILE->AdvancedSearch->SearchOperator2 = @$filter["w_PROFILE"];
		$this->PROFILE->AdvancedSearch->Save();

		// Field SESSION_ID
		$this->SESSION_ID->AdvancedSearch->SearchValue = @$filter["x_SESSION_ID"];
		$this->SESSION_ID->AdvancedSearch->SearchOperator = @$filter["z_SESSION_ID"];
		$this->SESSION_ID->AdvancedSearch->SearchCondition = @$filter["v_SESSION_ID"];
		$this->SESSION_ID->AdvancedSearch->SearchValue2 = @$filter["y_SESSION_ID"];
		$this->SESSION_ID->AdvancedSearch->SearchOperator2 = @$filter["w_SESSION_ID"];
		$this->SESSION_ID->AdvancedSearch->Save();

		// Field LAST_LOGIN
		$this->LAST_LOGIN->AdvancedSearch->SearchValue = @$filter["x_LAST_LOGIN"];
		$this->LAST_LOGIN->AdvancedSearch->SearchOperator = @$filter["z_LAST_LOGIN"];
		$this->LAST_LOGIN->AdvancedSearch->SearchCondition = @$filter["v_LAST_LOGIN"];
		$this->LAST_LOGIN->AdvancedSearch->SearchValue2 = @$filter["y_LAST_LOGIN"];
		$this->LAST_LOGIN->AdvancedSearch->SearchOperator2 = @$filter["w_LAST_LOGIN"];
		$this->LAST_LOGIN->AdvancedSearch->Save();

		// Field LAST_LOGOUT
		$this->LAST_LOGOUT->AdvancedSearch->SearchValue = @$filter["x_LAST_LOGOUT"];
		$this->LAST_LOGOUT->AdvancedSearch->SearchOperator = @$filter["z_LAST_LOGOUT"];
		$this->LAST_LOGOUT->AdvancedSearch->SearchCondition = @$filter["v_LAST_LOGOUT"];
		$this->LAST_LOGOUT->AdvancedSearch->SearchValue2 = @$filter["y_LAST_LOGOUT"];
		$this->LAST_LOGOUT->AdvancedSearch->SearchOperator2 = @$filter["w_LAST_LOGOUT"];
		$this->LAST_LOGOUT->AdvancedSearch->Save();

		// Field DEVICE_ID
		$this->DEVICE_ID->AdvancedSearch->SearchValue = @$filter["x_DEVICE_ID"];
		$this->DEVICE_ID->AdvancedSearch->SearchOperator = @$filter["z_DEVICE_ID"];
		$this->DEVICE_ID->AdvancedSearch->SearchCondition = @$filter["v_DEVICE_ID"];
		$this->DEVICE_ID->AdvancedSearch->SearchValue2 = @$filter["y_DEVICE_ID"];
		$this->DEVICE_ID->AdvancedSearch->SearchOperator2 = @$filter["w_DEVICE_ID"];
		$this->DEVICE_ID->AdvancedSearch->Save();

		// Field INFO
		$this->INFO->AdvancedSearch->SearchValue = @$filter["x_INFO"];
		$this->INFO->AdvancedSearch->SearchOperator = @$filter["z_INFO"];
		$this->INFO->AdvancedSearch->SearchCondition = @$filter["v_INFO"];
		$this->INFO->AdvancedSearch->SearchValue2 = @$filter["y_INFO"];
		$this->INFO->AdvancedSearch->SearchOperator2 = @$filter["w_INFO"];
		$this->INFO->AdvancedSearch->Save();
		$this->BasicSearch->setKeyword(@$filter[EW_TABLE_BASIC_SEARCH]);
		$this->BasicSearch->setType(@$filter[EW_TABLE_BASIC_SEARCH_TYPE]);
	}

	// Return basic search SQL
	function BasicSearchSQL($arKeywords, $type) {
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $this->USER_ID, $arKeywords, $type);
		$this->BuildBasicSearchSQL($sWhere, $this->USER_NAME, $arKeywords, $type);
		$this->BuildBasicSearchSQL($sWhere, $this->PASSWD, $arKeywords, $type);
		$this->BuildBasicSearchSQL($sWhere, $this->_EMAIL, $arKeywords, $type);
		$this->BuildBasicSearchSQL($sWhere, $this->IS_ACTIVE, $arKeywords, $type);
		$this->BuildBasicSearchSQL($sWhere, $this->PROFILE, $arKeywords, $type);
		$this->BuildBasicSearchSQL($sWhere, $this->SESSION_ID, $arKeywords, $type);
		$this->BuildBasicSearchSQL($sWhere, $this->DEVICE_ID, $arKeywords, $type);
		$this->BuildBasicSearchSQL($sWhere, $this->INFO, $arKeywords, $type);
		return $sWhere;
	}

	// Build basic search SQL
	function BuildBasicSearchSQL(&$Where, &$Fld, $arKeywords, $type) {
		global $EW_BASIC_SEARCH_IGNORE_PATTERN;
		$sDefCond = ($type == "OR") ? "OR" : "AND";
		$arSQL = array(); // Array for SQL parts
		$arCond = array(); // Array for search conditions
		$cnt = count($arKeywords);
		$j = 0; // Number of SQL parts
		for ($i = 0; $i < $cnt; $i++) {
			$Keyword = $arKeywords[$i];
			$Keyword = trim($Keyword);
			if ($EW_BASIC_SEARCH_IGNORE_PATTERN <> "") {
				$Keyword = preg_replace($EW_BASIC_SEARCH_IGNORE_PATTERN, "\\", $Keyword);
				$ar = explode("\\", $Keyword);
			} else {
				$ar = array($Keyword);
			}
			foreach ($ar as $Keyword) {
				if ($Keyword <> "") {
					$sWrk = "";
					if ($Keyword == "OR" && $type == "") {
						if ($j > 0)
							$arCond[$j-1] = "OR";
					} elseif ($Keyword == EW_NULL_VALUE) {
						$sWrk = $Fld->FldExpression . " IS NULL";
					} elseif ($Keyword == EW_NOT_NULL_VALUE) {
						$sWrk = $Fld->FldExpression . " IS NOT NULL";
					} elseif ($Fld->FldIsVirtual) {
						$sWrk = $Fld->FldVirtualExpression . ew_Like(ew_QuotedValue("%" . $Keyword . "%", EW_DATATYPE_STRING, $this->DBID), $this->DBID);
					} elseif ($Fld->FldDataType != EW_DATATYPE_NUMBER || is_numeric($Keyword)) {
						$sWrk = $Fld->FldBasicSearchExpression . ew_Like(ew_QuotedValue("%" . $Keyword . "%", EW_DATATYPE_STRING, $this->DBID), $this->DBID);
					}
					if ($sWrk <> "") {
						$arSQL[$j] = $sWrk;
						$arCond[$j] = $sDefCond;
						$j += 1;
					}
				}
			}
		}
		$cnt = count($arSQL);
		$bQuoted = FALSE;
		$sSql = "";
		if ($cnt > 0) {
			for ($i = 0; $i < $cnt-1; $i++) {
				if ($arCond[$i] == "OR") {
					if (!$bQuoted) $sSql .= "(";
					$bQuoted = TRUE;
				}
				$sSql .= $arSQL[$i];
				if ($bQuoted && $arCond[$i] <> "OR") {
					$sSql .= ")";
					$bQuoted = FALSE;
				}
				$sSql .= " " . $arCond[$i] . " ";
			}
			$sSql .= $arSQL[$cnt-1];
			if ($bQuoted)
				$sSql .= ")";
		}
		if ($sSql <> "") {
			if ($Where <> "") $Where .= " OR ";
			$Where .= "(" . $sSql . ")";
		}
	}

	// Return basic search WHERE clause based on search keyword and type
	function BasicSearchWhere($Default = FALSE) {
		global $Security;
		$sSearchStr = "";
		$sSearchKeyword = ($Default) ? $this->BasicSearch->KeywordDefault : $this->BasicSearch->Keyword;
		$sSearchType = ($Default) ? $this->BasicSearch->TypeDefault : $this->BasicSearch->Type;

		// Get search SQL
		if ($sSearchKeyword <> "") {
			$ar = $this->BasicSearch->KeywordList($Default);

			// Search keyword in any fields
			if (($sSearchType == "OR" || $sSearchType == "AND") && $this->BasicSearch->BasicSearchAnyFields) {
				foreach ($ar as $sKeyword) {
					if ($sKeyword <> "") {
						if ($sSearchStr <> "") $sSearchStr .= " " . $sSearchType . " ";
						$sSearchStr .= "(" . $this->BasicSearchSQL(array($sKeyword), $sSearchType) . ")";
					}
				}
			} else {
				$sSearchStr = $this->BasicSearchSQL($ar, $sSearchType);
			}
			if (!$Default && in_array($this->Command, array("", "reset", "resetall"))) $this->Command = "search";
		}
		if (!$Default && $this->Command == "search") {
			$this->BasicSearch->setKeyword($sSearchKeyword);
			$this->BasicSearch->setType($sSearchType);
		}
		return $sSearchStr;
	}

	// Check if search parm exists
	function CheckSearchParms() {

		// Check basic search
		if ($this->BasicSearch->IssetSession())
			return TRUE;
		return FALSE;
	}

	// Clear all search parameters
	function ResetSearchParms() {

		// Clear search WHERE clause
		$this->SearchWhere = "";
		$this->setSearchWhere($this->SearchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();
	}

	// Load advanced search default values
	function LoadAdvancedSearchDefault() {
		return FALSE;
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		$this->BasicSearch->UnsetSession();
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		$this->RestoreSearch = TRUE;

		// Restore basic search values
		$this->BasicSearch->Load();
	}

	// Set up sort parameters
	function SetupSortOrder() {

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$this->CurrentOrder = @$_GET["order"];
			$this->CurrentOrderType = @$_GET["ordertype"];
			$this->UpdateSort($this->USER_ID); // USER_ID
			$this->UpdateSort($this->USER_NAME); // USER_NAME
			$this->UpdateSort($this->PASSWD); // PASSWD
			$this->UpdateSort($this->_EMAIL); // EMAIL
			$this->UpdateSort($this->IS_ACTIVE); // IS_ACTIVE
			$this->UpdateSort($this->USER_LEVEL); // USER_LEVEL
			$this->UpdateSort($this->SESSION_ID); // SESSION_ID
			$this->UpdateSort($this->LAST_LOGIN); // LAST_LOGIN
			$this->UpdateSort($this->LAST_LOGOUT); // LAST_LOGOUT
			$this->UpdateSort($this->DEVICE_ID); // DEVICE_ID
			$this->UpdateSort($this->INFO); // INFO
			$this->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		$sOrderBy = $this->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($this->getSqlOrderBy() <> "") {
				$sOrderBy = $this->getSqlOrderBy();
				$this->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// - cmd=reset (Reset search parameters)
	// - cmd=resetall (Reset search and master/detail parameters)
	// - cmd=resetsort (Reset sort parameters)
	function ResetCmd() {

		// Check if reset command
		if (substr($this->Command,0,5) == "reset") {

			// Reset search criteria
			if ($this->Command == "reset" || $this->Command == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if ($this->Command == "resetsort") {
				$sOrderBy = "";
				$this->setSessionOrderBy($sOrderBy);
				$this->USER_ID->setSort("");
				$this->USER_NAME->setSort("");
				$this->PASSWD->setSort("");
				$this->_EMAIL->setSort("");
				$this->IS_ACTIVE->setSort("");
				$this->USER_LEVEL->setSort("");
				$this->SESSION_ID->setSort("");
				$this->LAST_LOGIN->setSort("");
				$this->LAST_LOGOUT->setSort("");
				$this->DEVICE_ID->setSort("");
				$this->INFO->setSort("");
			}

			// Reset start position
			$this->StartRec = 1;
			$this->setStartRecordNumber($this->StartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $Language;

		// Add group option item
		$item = &$this->ListOptions->Add($this->ListOptions->GroupOptionName);
		$item->Body = "";
		$item->OnLeft = FALSE;
		$item->Visible = FALSE;

		// List actions
		$item = &$this->ListOptions->Add("listactions");
		$item->CssClass = "text-nowrap";
		$item->OnLeft = FALSE;
		$item->Visible = FALSE;
		$item->ShowInButtonGroup = FALSE;
		$item->ShowInDropDown = FALSE;

		// "checkbox"
		$item = &$this->ListOptions->Add("checkbox");
		$item->Visible = FALSE;
		$item->OnLeft = FALSE;
		$item->Header = "<input type=\"checkbox\" name=\"key\" id=\"key\" onclick=\"ew_SelectAllKey(this);\">";
		$item->ShowInDropDown = FALSE;
		$item->ShowInButtonGroup = FALSE;

		// Drop down button for ListOptions
		$this->ListOptions->UseImageAndText = TRUE;
		$this->ListOptions->UseDropDownButton = FALSE;
		$this->ListOptions->DropDownButtonPhrase = $Language->Phrase("ButtonListOptions");
		$this->ListOptions->UseButtonGroup = FALSE;
		if ($this->ListOptions->UseButtonGroup && ew_IsMobile())
			$this->ListOptions->UseDropDownButton = TRUE;
		$this->ListOptions->ButtonClass = "btn-sm"; // Class for button group

		// Call ListOptions_Load event
		$this->ListOptions_Load();
		$this->SetupListOptionsExt();
		$item = &$this->ListOptions->GetItem($this->ListOptions->GroupOptionName);
		$item->Visible = $this->ListOptions->GroupOptionVisible();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $objForm;
		$this->ListOptions->LoadDefault();

		// Call ListOptions_Rendering event
		$this->ListOptions_Rendering();

		// Set up list action buttons
		$oListOpt = &$this->ListOptions->GetItem("listactions");
		if ($oListOpt && $this->Export == "" && $this->CurrentAction == "") {
			$body = "";
			$links = array();
			foreach ($this->ListActions->Items as $listaction) {
				if ($listaction->Select == EW_ACTION_SINGLE && $listaction->Allow) {
					$action = $listaction->Action;
					$caption = $listaction->Caption;
					$icon = ($listaction->Icon <> "") ? "<span class=\"" . ew_HtmlEncode(str_replace(" ewIcon", "", $listaction->Icon)) . "\" data-caption=\"" . ew_HtmlTitle($caption) . "\"></span> " : "";
					$links[] = "<li><a class=\"ewAction ewListAction\" data-action=\"" . ew_HtmlEncode($action) . "\" data-caption=\"" . ew_HtmlTitle($caption) . "\" href=\"\" onclick=\"ew_SubmitAction(event,jQuery.extend({key:" . $this->KeyToJson() . "}," . $listaction->ToJson(TRUE) . "));return false;\">" . $icon . $listaction->Caption . "</a></li>";
					if (count($links) == 1) // Single button
						$body = "<a class=\"ewAction ewListAction\" data-action=\"" . ew_HtmlEncode($action) . "\" title=\"" . ew_HtmlTitle($caption) . "\" data-caption=\"" . ew_HtmlTitle($caption) . "\" href=\"\" onclick=\"ew_SubmitAction(event,jQuery.extend({key:" . $this->KeyToJson() . "}," . $listaction->ToJson(TRUE) . "));return false;\">" . $Language->Phrase("ListActionButton") . "</a>";
				}
			}
			if (count($links) > 1) { // More than one buttons, use dropdown
				$body = "<button class=\"dropdown-toggle btn btn-default btn-sm ewActions\" title=\"" . ew_HtmlTitle($Language->Phrase("ListActionButton")) . "\" data-toggle=\"dropdown\">" . $Language->Phrase("ListActionButton") . "<b class=\"caret\"></b></button>";
				$content = "";
				foreach ($links as $link)
					$content .= "<li>" . $link . "</li>";
				$body .= "<ul class=\"dropdown-menu" . ($oListOpt->OnLeft ? "" : " dropdown-menu-right") . "\">". $content . "</ul>";
				$body = "<div class=\"btn-group\">" . $body . "</div>";
			}
			if (count($links) > 0) {
				$oListOpt->Body = $body;
				$oListOpt->Visible = TRUE;
			}
		}

		// "checkbox"
		$oListOpt = &$this->ListOptions->Items["checkbox"];
		$this->RenderListOptionsExt();

		// Call ListOptions_Rendered event
		$this->ListOptions_Rendered();
	}

	// Set up other options
	function SetupOtherOptions() {
		global $Language, $Security;
		$options = &$this->OtherOptions;
		$option = $options["action"];

		// Set up options default
		foreach ($options as &$option) {
			$option->UseImageAndText = TRUE;
			$option->UseDropDownButton = FALSE;
			$option->UseButtonGroup = TRUE;
			$option->ButtonClass = "btn-sm"; // Class for button group
			$item = &$option->Add($option->GroupOptionName);
			$item->Body = "";
			$item->Visible = FALSE;
		}
		$options["addedit"]->DropDownButtonPhrase = $Language->Phrase("ButtonAddEdit");
		$options["detail"]->DropDownButtonPhrase = $Language->Phrase("ButtonDetails");
		$options["action"]->DropDownButtonPhrase = $Language->Phrase("ButtonActions");

		// Filter button
		$item = &$this->FilterOptions->Add("savecurrentfilter");
		$item->Body = "<a class=\"ewSaveFilter\" data-form=\"fm_userslistsrch\" href=\"#\">" . $Language->Phrase("SaveCurrentFilter") . "</a>";
		$item->Visible = TRUE;
		$item = &$this->FilterOptions->Add("deletefilter");
		$item->Body = "<a class=\"ewDeleteFilter\" data-form=\"fm_userslistsrch\" href=\"#\">" . $Language->Phrase("DeleteFilter") . "</a>";
		$item->Visible = TRUE;
		$this->FilterOptions->UseDropDownButton = TRUE;
		$this->FilterOptions->UseButtonGroup = !$this->FilterOptions->UseDropDownButton;
		$this->FilterOptions->DropDownButtonPhrase = $Language->Phrase("Filters");

		// Add group option item
		$item = &$this->FilterOptions->Add($this->FilterOptions->GroupOptionName);
		$item->Body = "";
		$item->Visible = FALSE;
	}

	// Render other options
	function RenderOtherOptions() {
		global $Language, $Security;
		$options = &$this->OtherOptions;
			$option = &$options["action"];

			// Set up list action buttons
			foreach ($this->ListActions->Items as $listaction) {
				if ($listaction->Select == EW_ACTION_MULTIPLE) {
					$item = &$option->Add("custom_" . $listaction->Action);
					$caption = $listaction->Caption;
					$icon = ($listaction->Icon <> "") ? "<span class=\"" . ew_HtmlEncode($listaction->Icon) . "\" data-caption=\"" . ew_HtmlEncode($caption) . "\"></span> " : $caption;
					$item->Body = "<a class=\"ewAction ewListAction\" title=\"" . ew_HtmlEncode($caption) . "\" data-caption=\"" . ew_HtmlEncode($caption) . "\" href=\"\" onclick=\"ew_SubmitAction(event,jQuery.extend({f:document.fm_userslist}," . $listaction->ToJson(TRUE) . "));return false;\">" . $icon . "</a>";
					$item->Visible = $listaction->Allow;
				}
			}

			// Hide grid edit and other options
			if ($this->TotalRecs <= 0) {
				$option = &$options["addedit"];
				$item = &$option->GetItem("gridedit");
				if ($item) $item->Visible = FALSE;
				$option = &$options["action"];
				$option->HideAllOptions();
			}
	}

	// Process list action
	function ProcessListAction() {
		global $Language, $Security;
		$userlist = "";
		$user = "";
		$sFilter = $this->GetKeyFilter();
		$UserAction = @$_POST["useraction"];
		if ($sFilter <> "" && $UserAction <> "") {

			// Check permission first
			$ActionCaption = $UserAction;
			if (array_key_exists($UserAction, $this->ListActions->Items)) {
				$ActionCaption = $this->ListActions->Items[$UserAction]->Caption;
				if (!$this->ListActions->Items[$UserAction]->Allow) {
					$errmsg = str_replace('%s', $ActionCaption, $Language->Phrase("CustomActionNotAllowed"));
					if (@$_POST["ajax"] == $UserAction) // Ajax
						echo "<p class=\"text-danger\">" . $errmsg . "</p>";
					else
						$this->setFailureMessage($errmsg);
					return FALSE;
				}
			}
			$this->CurrentFilter = $sFilter;
			$sSql = $this->SQL();
			$conn = &$this->Connection();
			$conn->raiseErrorFn = $GLOBALS["EW_ERROR_FN"];
			$rs = $conn->Execute($sSql);
			$conn->raiseErrorFn = '';
			$this->CurrentAction = $UserAction;

			// Call row action event
			if ($rs && !$rs->EOF) {
				$conn->BeginTrans();
				$this->SelectedCount = $rs->RecordCount();
				$this->SelectedIndex = 0;
				while (!$rs->EOF) {
					$this->SelectedIndex++;
					$row = $rs->fields;
					$Processed = $this->Row_CustomAction($UserAction, $row);
					if (!$Processed) break;
					$rs->MoveNext();
				}
				if ($Processed) {
					$conn->CommitTrans(); // Commit the changes
					if ($this->getSuccessMessage() == "")
						$this->setSuccessMessage(str_replace('%s', $ActionCaption, $Language->Phrase("CustomActionCompleted"))); // Set up success message
				} else {
					$conn->RollbackTrans(); // Rollback changes

					// Set up error message
					if ($this->getSuccessMessage() <> "" || $this->getFailureMessage() <> "") {

						// Use the message, do nothing
					} elseif ($this->CancelMessage <> "") {
						$this->setFailureMessage($this->CancelMessage);
						$this->CancelMessage = "";
					} else {
						$this->setFailureMessage(str_replace('%s', $ActionCaption, $Language->Phrase("CustomActionFailed")));
					}
				}
			}
			if ($rs)
				$rs->Close();
			$this->CurrentAction = ""; // Clear action
			if (@$_POST["ajax"] == $UserAction) { // Ajax
				if ($this->getSuccessMessage() <> "") {
					echo "<p class=\"text-success\">" . $this->getSuccessMessage() . "</p>";
					$this->ClearSuccessMessage(); // Clear message
				}
				if ($this->getFailureMessage() <> "") {
					echo "<p class=\"text-danger\">" . $this->getFailureMessage() . "</p>";
					$this->ClearFailureMessage(); // Clear message
				}
				return TRUE;
			}
		}
		return FALSE; // Not ajax request
	}

	// Set up search options
	function SetupSearchOptions() {
		global $Language;
		$this->SearchOptions = new cListOptions();
		$this->SearchOptions->Tag = "div";
		$this->SearchOptions->TagClassName = "ewSearchOption";

		// Search button
		$item = &$this->SearchOptions->Add("searchtoggle");
		$SearchToggleClass = ($this->SearchWhere <> "") ? " active" : " active";
		$item->Body = "<button type=\"button\" class=\"btn btn-default ewSearchToggle" . $SearchToggleClass . "\" title=\"" . $Language->Phrase("SearchPanel") . "\" data-caption=\"" . $Language->Phrase("SearchPanel") . "\" data-toggle=\"button\" data-form=\"fm_userslistsrch\">" . $Language->Phrase("SearchLink") . "</button>";
		$item->Visible = TRUE;

		// Show all button
		$item = &$this->SearchOptions->Add("showall");
		$item->Body = "<a class=\"btn btn-default ewShowAll\" title=\"" . $Language->Phrase("ShowAll") . "\" data-caption=\"" . $Language->Phrase("ShowAll") . "\" href=\"" . $this->PageUrl() . "cmd=reset\">" . $Language->Phrase("ShowAllBtn") . "</a>";
		$item->Visible = ($this->SearchWhere <> $this->DefaultSearchWhere && $this->SearchWhere <> "0=101");

		// Button group for search
		$this->SearchOptions->UseDropDownButton = FALSE;
		$this->SearchOptions->UseImageAndText = TRUE;
		$this->SearchOptions->UseButtonGroup = TRUE;
		$this->SearchOptions->DropDownButtonPhrase = $Language->Phrase("ButtonSearch");

		// Add group option item
		$item = &$this->SearchOptions->Add($this->SearchOptions->GroupOptionName);
		$item->Body = "";
		$item->Visible = FALSE;

		// Hide search options
		if ($this->Export <> "" || $this->CurrentAction <> "")
			$this->SearchOptions->HideAllOptions();
	}

	function SetupListOptionsExt() {
		global $Security, $Language;

		// Hide detail items for dropdown if necessary
		$this->ListOptions->HideDetailItemsForDropDown();
	}

	function RenderListOptionsExt() {
		global $Security, $Language;
	}

	// Set up starting record parameters
	function SetupStartRec() {
		if ($this->DisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->StartRec = $_GET[EW_TABLE_START_REC];
				$this->setStartRecordNumber($this->StartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$PageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($PageNo)) {
					$this->StartRec = ($PageNo-1)*$this->DisplayRecs+1;
					if ($this->StartRec <= 0) {
						$this->StartRec = 1;
					} elseif ($this->StartRec >= intval(($this->TotalRecs-1)/$this->DisplayRecs)*$this->DisplayRecs+1) {
						$this->StartRec = intval(($this->TotalRecs-1)/$this->DisplayRecs)*$this->DisplayRecs+1;
					}
					$this->setStartRecordNumber($this->StartRec);
				}
			}
		}
		$this->StartRec = $this->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->StartRec) || $this->StartRec == "") { // Avoid invalid start record counter
			$this->StartRec = 1; // Reset start record counter
			$this->setStartRecordNumber($this->StartRec);
		} elseif (intval($this->StartRec) > intval($this->TotalRecs)) { // Avoid starting record > total records
			$this->StartRec = intval(($this->TotalRecs-1)/$this->DisplayRecs)*$this->DisplayRecs+1; // Point to last page first record
			$this->setStartRecordNumber($this->StartRec);
		} elseif (($this->StartRec-1) % $this->DisplayRecs <> 0) {
			$this->StartRec = intval(($this->StartRec-1)/$this->DisplayRecs)*$this->DisplayRecs+1; // Point to page boundary
			$this->setStartRecordNumber($this->StartRec);
		}
	}

	// Load basic search values
	function LoadBasicSearchValues() {
		$this->BasicSearch->Keyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		if ($this->BasicSearch->Keyword <> "" && $this->Command == "") $this->Command = "search";
		$this->BasicSearch->Type = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {

		// Load List page SQL
		$sSql = $this->ListSQL();
		$conn = &$this->Connection();

		// Load recordset
		$dbtype = ew_GetConnectionType($this->DBID);
		if ($this->UseSelectLimit) {
			$conn->raiseErrorFn = $GLOBALS["EW_ERROR_FN"];
			if ($dbtype == "MSSQL") {
				$rs = $conn->SelectLimit($sSql, $rowcnt, $offset, array("_hasOrderBy" => trim($this->getOrderBy()) || trim($this->getSessionOrderBy())));
			} else {
				$rs = $conn->SelectLimit($sSql, $rowcnt, $offset);
			}
			$conn->raiseErrorFn = '';
		} else {
			$rs = ew_LoadRecordset($sSql, $conn);
		}

		// Call Recordset Selected event
		$this->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $Security, $Language;
		$sFilter = $this->KeyFilter();

		// Call Row Selecting event
		$this->Row_Selecting($sFilter);

		// Load SQL based on filter
		$this->CurrentFilter = $sFilter;
		$sSql = $this->SQL();
		$conn = &$this->Connection();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql, $conn);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues($rs = NULL) {
		if ($rs && !$rs->EOF)
			$row = $rs->fields;
		else
			$row = $this->NewRow(); 

		// Call Row Selected event
		$this->Row_Selected($row);
		if (!$rs || $rs->EOF)
			return;
		$this->USER_ID->setDbValue($row['USER_ID']);
		$this->USER_NAME->setDbValue($row['USER_NAME']);
		$this->PASSWD->setDbValue($row['PASSWD']);
		$this->_EMAIL->setDbValue($row['EMAIL']);
		$this->IS_ACTIVE->setDbValue($row['IS_ACTIVE']);
		$this->USER_LEVEL->setDbValue($row['USER_LEVEL']);
		$this->PROFILE->setDbValue($row['PROFILE']);
		$this->SESSION_ID->setDbValue($row['SESSION_ID']);
		$this->LAST_LOGIN->setDbValue($row['LAST_LOGIN']);
		$this->LAST_LOGOUT->setDbValue($row['LAST_LOGOUT']);
		$this->DEVICE_ID->setDbValue($row['DEVICE_ID']);
		$this->INFO->setDbValue($row['INFO']);
	}

	// Return a row with default values
	function NewRow() {
		$row = array();
		$row['USER_ID'] = NULL;
		$row['USER_NAME'] = NULL;
		$row['PASSWD'] = NULL;
		$row['EMAIL'] = NULL;
		$row['IS_ACTIVE'] = NULL;
		$row['USER_LEVEL'] = NULL;
		$row['PROFILE'] = NULL;
		$row['SESSION_ID'] = NULL;
		$row['LAST_LOGIN'] = NULL;
		$row['LAST_LOGOUT'] = NULL;
		$row['DEVICE_ID'] = NULL;
		$row['INFO'] = NULL;
		return $row;
	}

	// Load DbValue from recordset
	function LoadDbValues(&$rs) {
		if (!$rs || !is_array($rs) && $rs->EOF)
			return;
		$row = is_array($rs) ? $rs : $rs->fields;
		$this->USER_ID->DbValue = $row['USER_ID'];
		$this->USER_NAME->DbValue = $row['USER_NAME'];
		$this->PASSWD->DbValue = $row['PASSWD'];
		$this->_EMAIL->DbValue = $row['EMAIL'];
		$this->IS_ACTIVE->DbValue = $row['IS_ACTIVE'];
		$this->USER_LEVEL->DbValue = $row['USER_LEVEL'];
		$this->PROFILE->DbValue = $row['PROFILE'];
		$this->SESSION_ID->DbValue = $row['SESSION_ID'];
		$this->LAST_LOGIN->DbValue = $row['LAST_LOGIN'];
		$this->LAST_LOGOUT->DbValue = $row['LAST_LOGOUT'];
		$this->DEVICE_ID->DbValue = $row['DEVICE_ID'];
		$this->INFO->DbValue = $row['INFO'];
	}

	// Load old record
	function LoadOldRecord() {
		return FALSE;
	}

	// Render row values based on field settings
	function RenderRow() {
		global $Security, $Language, $gsLanguage;

		// Initialize URLs
		$this->ViewUrl = $this->GetViewUrl();
		$this->EditUrl = $this->GetEditUrl();
		$this->InlineEditUrl = $this->GetInlineEditUrl();
		$this->CopyUrl = $this->GetCopyUrl();
		$this->InlineCopyUrl = $this->GetInlineCopyUrl();
		$this->DeleteUrl = $this->GetDeleteUrl();

		// Call Row_Rendering event
		$this->Row_Rendering();

		// Common render codes for all row types
		// USER_ID
		// USER_NAME
		// PASSWD
		// EMAIL
		// IS_ACTIVE
		// USER_LEVEL
		// PROFILE
		// SESSION_ID
		// LAST_LOGIN
		// LAST_LOGOUT
		// DEVICE_ID
		// INFO

		if ($this->RowType == EW_ROWTYPE_VIEW) { // View row

		// USER_ID
		$this->USER_ID->ViewValue = $this->USER_ID->CurrentValue;
		$this->USER_ID->ViewCustomAttributes = "";

		// USER_NAME
		$this->USER_NAME->ViewValue = $this->USER_NAME->CurrentValue;
		$this->USER_NAME->ViewCustomAttributes = "";

		// PASSWD
		$this->PASSWD->ViewValue = $this->PASSWD->CurrentValue;
		$this->PASSWD->ViewCustomAttributes = "";

		// EMAIL
		$this->_EMAIL->ViewValue = $this->_EMAIL->CurrentValue;
		$this->_EMAIL->ViewCustomAttributes = "";

		// IS_ACTIVE
		$this->IS_ACTIVE->ViewValue = $this->IS_ACTIVE->CurrentValue;
		$this->IS_ACTIVE->ViewCustomAttributes = "";

		// USER_LEVEL
		$this->USER_LEVEL->ViewValue = $this->USER_LEVEL->CurrentValue;
		$this->USER_LEVEL->ViewCustomAttributes = "";

		// SESSION_ID
		$this->SESSION_ID->ViewValue = $this->SESSION_ID->CurrentValue;
		$this->SESSION_ID->ViewCustomAttributes = "";

		// LAST_LOGIN
		$this->LAST_LOGIN->ViewValue = $this->LAST_LOGIN->CurrentValue;
		$this->LAST_LOGIN->ViewValue = ew_FormatDateTime($this->LAST_LOGIN->ViewValue, 0);
		$this->LAST_LOGIN->ViewCustomAttributes = "";

		// LAST_LOGOUT
		$this->LAST_LOGOUT->ViewValue = $this->LAST_LOGOUT->CurrentValue;
		$this->LAST_LOGOUT->ViewValue = ew_FormatDateTime($this->LAST_LOGOUT->ViewValue, 0);
		$this->LAST_LOGOUT->ViewCustomAttributes = "";

		// DEVICE_ID
		$this->DEVICE_ID->ViewValue = $this->DEVICE_ID->CurrentValue;
		$this->DEVICE_ID->ViewCustomAttributes = "";

		// INFO
		$this->INFO->ViewValue = $this->INFO->CurrentValue;
		$this->INFO->ViewCustomAttributes = "";

			// USER_ID
			$this->USER_ID->LinkCustomAttributes = "";
			$this->USER_ID->HrefValue = "";
			$this->USER_ID->TooltipValue = "";

			// USER_NAME
			$this->USER_NAME->LinkCustomAttributes = "";
			$this->USER_NAME->HrefValue = "";
			$this->USER_NAME->TooltipValue = "";

			// PASSWD
			$this->PASSWD->LinkCustomAttributes = "";
			$this->PASSWD->HrefValue = "";
			$this->PASSWD->TooltipValue = "";

			// EMAIL
			$this->_EMAIL->LinkCustomAttributes = "";
			$this->_EMAIL->HrefValue = "";
			$this->_EMAIL->TooltipValue = "";

			// IS_ACTIVE
			$this->IS_ACTIVE->LinkCustomAttributes = "";
			$this->IS_ACTIVE->HrefValue = "";
			$this->IS_ACTIVE->TooltipValue = "";

			// USER_LEVEL
			$this->USER_LEVEL->LinkCustomAttributes = "";
			$this->USER_LEVEL->HrefValue = "";
			$this->USER_LEVEL->TooltipValue = "";

			// SESSION_ID
			$this->SESSION_ID->LinkCustomAttributes = "";
			$this->SESSION_ID->HrefValue = "";
			$this->SESSION_ID->TooltipValue = "";

			// LAST_LOGIN
			$this->LAST_LOGIN->LinkCustomAttributes = "";
			$this->LAST_LOGIN->HrefValue = "";
			$this->LAST_LOGIN->TooltipValue = "";

			// LAST_LOGOUT
			$this->LAST_LOGOUT->LinkCustomAttributes = "";
			$this->LAST_LOGOUT->HrefValue = "";
			$this->LAST_LOGOUT->TooltipValue = "";

			// DEVICE_ID
			$this->DEVICE_ID->LinkCustomAttributes = "";
			$this->DEVICE_ID->HrefValue = "";
			$this->DEVICE_ID->TooltipValue = "";

			// INFO
			$this->INFO->LinkCustomAttributes = "";
			$this->INFO->HrefValue = "";
			$this->INFO->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($this->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$this->Row_Rendered();
	}

	// Set up Breadcrumb
	function SetupBreadcrumb() {
		global $Breadcrumb, $Language;
		$Breadcrumb = new cBreadcrumb();
		$url = substr(ew_CurrentUrl(), strrpos(ew_CurrentUrl(), "/")+1);
		$url = preg_replace('/\?cmd=reset(all){0,1}$/i', '', $url); // Remove cmd=reset / cmd=resetall
		$Breadcrumb->Add("list", $this->TableVar, $url, "", $this->TableVar, TRUE);
	}

	// Setup lookup filters of a field
	function SetupLookupFilters($fld, $pageId = null) {
		global $gsLanguage;
		$pageId = $pageId ?: $this->PageID;
		switch ($fld->FldVar) {
		}
	}

	// Setup AutoSuggest filters of a field
	function SetupAutoSuggestFilters($fld, $pageId = null) {
		global $gsLanguage;
		$pageId = $pageId ?: $this->PageID;
		switch ($fld->FldVar) {
		}
	}

	// Page Load event
	function Page_Load() {

		//echo "Page Load";
	}

	// Page Unload event
	function Page_Unload() {

		//echo "Page Unload";
	}

	// Page Redirecting event
	function Page_Redirecting(&$url) {

		// Example:
		//$url = "your URL";

	}

	// Message Showing event
	// $type = ''|'success'|'failure'|'warning'
	function Message_Showing(&$msg, $type) {
		if ($type == 'success') {

			//$msg = "your success message";
		} elseif ($type == 'failure') {

			//$msg = "your failure message";
		} elseif ($type == 'warning') {

			//$msg = "your warning message";
		} else {

			//$msg = "your message";
		}
	}

	// Page Render event
	function Page_Render() {

		//echo "Page Render";
	}

	// Page Data Rendering event
	function Page_DataRendering(&$header) {

		// Example:
		//$header = "your header";

	}

	// Page Data Rendered event
	function Page_DataRendered(&$footer) {

		// Example:
		//$footer = "your footer";

	}

	// Form Custom Validate event
	function Form_CustomValidate(&$CustomError) {

		// Return error message in CustomError
		return TRUE;
	}

	// ListOptions Load event
	function ListOptions_Load() {

		// Example:
		//$opt = &$this->ListOptions->Add("new");
		//$opt->Header = "xxx";
		//$opt->OnLeft = TRUE; // Link on left
		//$opt->MoveTo(0); // Move to first column

	}

	// ListOptions Rendering event
	function ListOptions_Rendering() {

		//$GLOBALS["xxx_grid"]->DetailAdd = (...condition...); // Set to TRUE or FALSE conditionally
		//$GLOBALS["xxx_grid"]->DetailEdit = (...condition...); // Set to TRUE or FALSE conditionally
		//$GLOBALS["xxx_grid"]->DetailView = (...condition...); // Set to TRUE or FALSE conditionally

	}

	// ListOptions Rendered event
	function ListOptions_Rendered() {

		// Example:
		//$this->ListOptions->Items["new"]->Body = "xxx";

	}

	// Row Custom Action event
	function Row_CustomAction($action, $row) {

		// Return FALSE to abort
		return TRUE;
	}

	// Page Exporting event
	// $this->ExportDoc = export document object
	function Page_Exporting() {

		//$this->ExportDoc->Text = "my header"; // Export header
		//return FALSE; // Return FALSE to skip default export and use Row_Export event

		return TRUE; // Return TRUE to use default export and skip Row_Export event
	}

	// Row Export event
	// $this->ExportDoc = export document object
	function Row_Export($rs) {

		//$this->ExportDoc->Text .= "my content"; // Build HTML with field value: $rs["MyField"] or $this->MyField->ViewValue
	}

	// Page Exported event
	// $this->ExportDoc = export document object
	function Page_Exported() {

		//$this->ExportDoc->Text .= "my footer"; // Export footer
		//echo $this->ExportDoc->Text;

	}
}
?>
<?php ew_Header(FALSE) ?>
<?php

// Create page object
if (!isset($m_users_list)) $m_users_list = new cm_users_list();

// Page init
$m_users_list->Page_Init();

// Page main
$m_users_list->Page_Main();

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$m_users_list->Page_Render();
?>
<?php include_once "header.php" ?>
<script type="text/javascript">

// Form object
var CurrentPageID = EW_PAGE_ID = "list";
var CurrentForm = fm_userslist = new ew_Form("fm_userslist", "list");
fm_userslist.FormKeyCountName = '<?php echo $m_users_list->FormKeyCountName ?>';

// Form_CustomValidate event
fm_userslist.Form_CustomValidate = 
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid.
 	return true;
 }

// Use JavaScript validation or not
fm_userslist.ValidateRequired = <?php echo json_encode(EW_CLIENT_VALIDATE) ?>;

// Dynamic selection lists
// Form object for search

var CurrentSearchForm = fm_userslistsrch = new ew_Form("fm_userslistsrch");
</script>
<style type="text/css">
.ewTablePreviewRow { /* main table preview row color */
	background-color: #FFFFFF; /* preview row color */
}
.ewTablePreviewRow .ewGrid {
	display: table;
}
</style>
<div id="ewPreview" class="hide"><!-- preview -->
	<div class="nav-tabs-custom"><!-- .nav-tabs-custom -->
		<ul class="nav nav-tabs"></ul>
		<div class="tab-content"><!-- .tab-content -->
			<div class="tab-pane fade"></div>
		</div><!-- /.tab-content -->
	</div><!-- /.nav-tabs-custom -->
</div><!-- /preview -->
<script type="text/javascript" src="phpjs/ewpreview.js"></script>
<script type="text/javascript">
var EW_PREVIEW_PLACEMENT = EW_CSS_FLIP ? "right" : "left";
var EW_PREVIEW_SINGLE_ROW = false;
var EW_PREVIEW_OVERLAY = false;
</script>
<script type="text/javascript">

// Write your client script here, no need to add script tags.
</script>
<div class="ewToolbar">
<?php if ($m_users_list->TotalRecs > 0 && $m_users_list->ExportOptions->Visible()) { ?>
<?php $m_users_list->ExportOptions->Render("body") ?>
<?php } ?>
<?php if ($m_users_list->SearchOptions->Visible()) { ?>
<?php $m_users_list->SearchOptions->Render("body") ?>
<?php } ?>
<?php if ($m_users_list->FilterOptions->Visible()) { ?>
<?php $m_users_list->FilterOptions->Render("body") ?>
<?php } ?>
<div class="clearfix"></div>
</div>
<?php
	$bSelectLimit = $m_users_list->UseSelectLimit;
	if ($bSelectLimit) {
		if ($m_users_list->TotalRecs <= 0)
			$m_users_list->TotalRecs = $m_users->ListRecordCount();
	} else {
		if (!$m_users_list->Recordset && ($m_users_list->Recordset = $m_users_list->LoadRecordset()))
			$m_users_list->TotalRecs = $m_users_list->Recordset->RecordCount();
	}
	$m_users_list->StartRec = 1;
	if ($m_users_list->DisplayRecs <= 0 || ($m_users->Export <> "" && $m_users->ExportAll)) // Display all records
		$m_users_list->DisplayRecs = $m_users_list->TotalRecs;
	if (!($m_users->Export <> "" && $m_users->ExportAll))
		$m_users_list->SetupStartRec(); // Set up start record position
	if ($bSelectLimit)
		$m_users_list->Recordset = $m_users_list->LoadRecordset($m_users_list->StartRec-1, $m_users_list->DisplayRecs);

	// Set no record found message
	if ($m_users->CurrentAction == "" && $m_users_list->TotalRecs == 0) {
		if ($m_users_list->SearchWhere == "0=101")
			$m_users_list->setWarningMessage($Language->Phrase("EnterSearchCriteria"));
		else
			$m_users_list->setWarningMessage($Language->Phrase("NoRecord"));
	}
$m_users_list->RenderOtherOptions();
?>
<?php if ($m_users->Export == "" && $m_users->CurrentAction == "") { ?>
<form name="fm_userslistsrch" id="fm_userslistsrch" class="form-inline ewForm ewExtSearchForm" action="<?php echo ew_CurrentPage() ?>">
<?php $SearchPanelClass = ($m_users_list->SearchWhere <> "") ? " in" : " in"; ?>
<div id="fm_userslistsrch_SearchPanel" class="ewSearchPanel collapse<?php echo $SearchPanelClass ?>">
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="m_users">
	<div class="ewBasicSearch">
<div id="xsr_1" class="ewRow">
	<div class="ewQuickSearch input-group">
	<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" class="form-control" value="<?php echo ew_HtmlEncode($m_users_list->BasicSearch->getKeyword()) ?>" placeholder="<?php echo ew_HtmlEncode($Language->Phrase("Search")) ?>">
	<input type="hidden" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="<?php echo ew_HtmlEncode($m_users_list->BasicSearch->getType()) ?>">
	<div class="input-group-btn">
		<button type="button" data-toggle="dropdown" class="btn btn-default"><span id="searchtype"><?php echo $m_users_list->BasicSearch->getTypeNameShort() ?></span><span class="caret"></span></button>
		<ul class="dropdown-menu pull-right" role="menu">
			<li<?php if ($m_users_list->BasicSearch->getType() == "") echo " class=\"active\""; ?>><a href="javascript:void(0);" onclick="ew_SetSearchType(this)"><?php echo $Language->Phrase("QuickSearchAuto") ?></a></li>
			<li<?php if ($m_users_list->BasicSearch->getType() == "=") echo " class=\"active\""; ?>><a href="javascript:void(0);" onclick="ew_SetSearchType(this,'=')"><?php echo $Language->Phrase("QuickSearchExact") ?></a></li>
			<li<?php if ($m_users_list->BasicSearch->getType() == "AND") echo " class=\"active\""; ?>><a href="javascript:void(0);" onclick="ew_SetSearchType(this,'AND')"><?php echo $Language->Phrase("QuickSearchAll") ?></a></li>
			<li<?php if ($m_users_list->BasicSearch->getType() == "OR") echo " class=\"active\""; ?>><a href="javascript:void(0);" onclick="ew_SetSearchType(this,'OR')"><?php echo $Language->Phrase("QuickSearchAny") ?></a></li>
		</ul>
	<button class="btn btn-primary ewButton" name="btnsubmit" id="btnsubmit" type="submit"><?php echo $Language->Phrase("SearchBtn") ?></button>
	</div>
	</div>
</div>
	</div>
</div>
</form>
<?php } ?>
<?php $m_users_list->ShowPageHeader(); ?>
<?php
$m_users_list->ShowMessage();
?>
<?php if ($m_users_list->TotalRecs > 0 || $m_users->CurrentAction <> "") { ?>
<div class="box ewBox ewGrid<?php if ($m_users_list->IsAddOrEdit()) { ?> ewGridAddEdit<?php } ?> m_users">
<form name="fm_userslist" id="fm_userslist" class="form-inline ewForm ewListForm" action="<?php echo ew_CurrentPage() ?>" method="post">
<?php if ($m_users_list->CheckToken) { ?>
<input type="hidden" name="<?php echo EW_TOKEN_NAME ?>" value="<?php echo $m_users_list->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="m_users">
<div id="gmp_m_users" class="<?php if (ew_IsResponsiveLayout()) { ?>table-responsive <?php } ?>ewGridMiddlePanel">
<?php if ($m_users_list->TotalRecs > 0 || $m_users->CurrentAction == "gridedit") { ?>
<table id="tbl_m_userslist" class="table ewTable">
<thead>
	<tr class="ewTableHeader">
<?php

// Header row
$m_users_list->RowType = EW_ROWTYPE_HEADER;

// Render list options
$m_users_list->RenderListOptions();

// Render list options (header, left)
$m_users_list->ListOptions->Render("header", "left");
?>
<?php if ($m_users->USER_ID->Visible) { // USER_ID ?>
	<?php if ($m_users->SortUrl($m_users->USER_ID) == "") { ?>
		<th data-name="USER_ID" class="<?php echo $m_users->USER_ID->HeaderCellClass() ?>"><div id="elh_m_users_USER_ID" class="m_users_USER_ID"><div class="ewTableHeaderCaption"><?php echo $m_users->USER_ID->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="USER_ID" class="<?php echo $m_users->USER_ID->HeaderCellClass() ?>"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $m_users->SortUrl($m_users->USER_ID) ?>',1);"><div id="elh_m_users_USER_ID" class="m_users_USER_ID">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $m_users->USER_ID->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></span><span class="ewTableHeaderSort"><?php if ($m_users->USER_ID->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($m_users->USER_ID->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($m_users->USER_NAME->Visible) { // USER_NAME ?>
	<?php if ($m_users->SortUrl($m_users->USER_NAME) == "") { ?>
		<th data-name="USER_NAME" class="<?php echo $m_users->USER_NAME->HeaderCellClass() ?>"><div id="elh_m_users_USER_NAME" class="m_users_USER_NAME"><div class="ewTableHeaderCaption"><?php echo $m_users->USER_NAME->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="USER_NAME" class="<?php echo $m_users->USER_NAME->HeaderCellClass() ?>"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $m_users->SortUrl($m_users->USER_NAME) ?>',1);"><div id="elh_m_users_USER_NAME" class="m_users_USER_NAME">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $m_users->USER_NAME->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></span><span class="ewTableHeaderSort"><?php if ($m_users->USER_NAME->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($m_users->USER_NAME->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($m_users->PASSWD->Visible) { // PASSWD ?>
	<?php if ($m_users->SortUrl($m_users->PASSWD) == "") { ?>
		<th data-name="PASSWD" class="<?php echo $m_users->PASSWD->HeaderCellClass() ?>"><div id="elh_m_users_PASSWD" class="m_users_PASSWD"><div class="ewTableHeaderCaption"><?php echo $m_users->PASSWD->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="PASSWD" class="<?php echo $m_users->PASSWD->HeaderCellClass() ?>"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $m_users->SortUrl($m_users->PASSWD) ?>',1);"><div id="elh_m_users_PASSWD" class="m_users_PASSWD">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $m_users->PASSWD->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></span><span class="ewTableHeaderSort"><?php if ($m_users->PASSWD->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($m_users->PASSWD->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($m_users->_EMAIL->Visible) { // EMAIL ?>
	<?php if ($m_users->SortUrl($m_users->_EMAIL) == "") { ?>
		<th data-name="_EMAIL" class="<?php echo $m_users->_EMAIL->HeaderCellClass() ?>"><div id="elh_m_users__EMAIL" class="m_users__EMAIL"><div class="ewTableHeaderCaption"><?php echo $m_users->_EMAIL->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="_EMAIL" class="<?php echo $m_users->_EMAIL->HeaderCellClass() ?>"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $m_users->SortUrl($m_users->_EMAIL) ?>',1);"><div id="elh_m_users__EMAIL" class="m_users__EMAIL">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $m_users->_EMAIL->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></span><span class="ewTableHeaderSort"><?php if ($m_users->_EMAIL->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($m_users->_EMAIL->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($m_users->IS_ACTIVE->Visible) { // IS_ACTIVE ?>
	<?php if ($m_users->SortUrl($m_users->IS_ACTIVE) == "") { ?>
		<th data-name="IS_ACTIVE" class="<?php echo $m_users->IS_ACTIVE->HeaderCellClass() ?>"><div id="elh_m_users_IS_ACTIVE" class="m_users_IS_ACTIVE"><div class="ewTableHeaderCaption"><?php echo $m_users->IS_ACTIVE->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="IS_ACTIVE" class="<?php echo $m_users->IS_ACTIVE->HeaderCellClass() ?>"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $m_users->SortUrl($m_users->IS_ACTIVE) ?>',1);"><div id="elh_m_users_IS_ACTIVE" class="m_users_IS_ACTIVE">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $m_users->IS_ACTIVE->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></span><span class="ewTableHeaderSort"><?php if ($m_users->IS_ACTIVE->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($m_users->IS_ACTIVE->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($m_users->USER_LEVEL->Visible) { // USER_LEVEL ?>
	<?php if ($m_users->SortUrl($m_users->USER_LEVEL) == "") { ?>
		<th data-name="USER_LEVEL" class="<?php echo $m_users->USER_LEVEL->HeaderCellClass() ?>"><div id="elh_m_users_USER_LEVEL" class="m_users_USER_LEVEL"><div class="ewTableHeaderCaption"><?php echo $m_users->USER_LEVEL->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="USER_LEVEL" class="<?php echo $m_users->USER_LEVEL->HeaderCellClass() ?>"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $m_users->SortUrl($m_users->USER_LEVEL) ?>',1);"><div id="elh_m_users_USER_LEVEL" class="m_users_USER_LEVEL">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $m_users->USER_LEVEL->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($m_users->USER_LEVEL->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($m_users->USER_LEVEL->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($m_users->SESSION_ID->Visible) { // SESSION_ID ?>
	<?php if ($m_users->SortUrl($m_users->SESSION_ID) == "") { ?>
		<th data-name="SESSION_ID" class="<?php echo $m_users->SESSION_ID->HeaderCellClass() ?>"><div id="elh_m_users_SESSION_ID" class="m_users_SESSION_ID"><div class="ewTableHeaderCaption"><?php echo $m_users->SESSION_ID->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="SESSION_ID" class="<?php echo $m_users->SESSION_ID->HeaderCellClass() ?>"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $m_users->SortUrl($m_users->SESSION_ID) ?>',1);"><div id="elh_m_users_SESSION_ID" class="m_users_SESSION_ID">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $m_users->SESSION_ID->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></span><span class="ewTableHeaderSort"><?php if ($m_users->SESSION_ID->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($m_users->SESSION_ID->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($m_users->LAST_LOGIN->Visible) { // LAST_LOGIN ?>
	<?php if ($m_users->SortUrl($m_users->LAST_LOGIN) == "") { ?>
		<th data-name="LAST_LOGIN" class="<?php echo $m_users->LAST_LOGIN->HeaderCellClass() ?>"><div id="elh_m_users_LAST_LOGIN" class="m_users_LAST_LOGIN"><div class="ewTableHeaderCaption"><?php echo $m_users->LAST_LOGIN->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="LAST_LOGIN" class="<?php echo $m_users->LAST_LOGIN->HeaderCellClass() ?>"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $m_users->SortUrl($m_users->LAST_LOGIN) ?>',1);"><div id="elh_m_users_LAST_LOGIN" class="m_users_LAST_LOGIN">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $m_users->LAST_LOGIN->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($m_users->LAST_LOGIN->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($m_users->LAST_LOGIN->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($m_users->LAST_LOGOUT->Visible) { // LAST_LOGOUT ?>
	<?php if ($m_users->SortUrl($m_users->LAST_LOGOUT) == "") { ?>
		<th data-name="LAST_LOGOUT" class="<?php echo $m_users->LAST_LOGOUT->HeaderCellClass() ?>"><div id="elh_m_users_LAST_LOGOUT" class="m_users_LAST_LOGOUT"><div class="ewTableHeaderCaption"><?php echo $m_users->LAST_LOGOUT->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="LAST_LOGOUT" class="<?php echo $m_users->LAST_LOGOUT->HeaderCellClass() ?>"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $m_users->SortUrl($m_users->LAST_LOGOUT) ?>',1);"><div id="elh_m_users_LAST_LOGOUT" class="m_users_LAST_LOGOUT">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $m_users->LAST_LOGOUT->FldCaption() ?></span><span class="ewTableHeaderSort"><?php if ($m_users->LAST_LOGOUT->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($m_users->LAST_LOGOUT->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($m_users->DEVICE_ID->Visible) { // DEVICE_ID ?>
	<?php if ($m_users->SortUrl($m_users->DEVICE_ID) == "") { ?>
		<th data-name="DEVICE_ID" class="<?php echo $m_users->DEVICE_ID->HeaderCellClass() ?>"><div id="elh_m_users_DEVICE_ID" class="m_users_DEVICE_ID"><div class="ewTableHeaderCaption"><?php echo $m_users->DEVICE_ID->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="DEVICE_ID" class="<?php echo $m_users->DEVICE_ID->HeaderCellClass() ?>"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $m_users->SortUrl($m_users->DEVICE_ID) ?>',1);"><div id="elh_m_users_DEVICE_ID" class="m_users_DEVICE_ID">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $m_users->DEVICE_ID->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></span><span class="ewTableHeaderSort"><?php if ($m_users->DEVICE_ID->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($m_users->DEVICE_ID->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($m_users->INFO->Visible) { // INFO ?>
	<?php if ($m_users->SortUrl($m_users->INFO) == "") { ?>
		<th data-name="INFO" class="<?php echo $m_users->INFO->HeaderCellClass() ?>"><div id="elh_m_users_INFO" class="m_users_INFO"><div class="ewTableHeaderCaption"><?php echo $m_users->INFO->FldCaption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="INFO" class="<?php echo $m_users->INFO->HeaderCellClass() ?>"><div class="ewPointer" onclick="ew_Sort(event,'<?php echo $m_users->SortUrl($m_users->INFO) ?>',1);"><div id="elh_m_users_INFO" class="m_users_INFO">
			<div class="ewTableHeaderBtn"><span class="ewTableHeaderCaption"><?php echo $m_users->INFO->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></span><span class="ewTableHeaderSort"><?php if ($m_users->INFO->getSort() == "ASC") { ?><span class="caret ewSortUp"></span><?php } elseif ($m_users->INFO->getSort() == "DESC") { ?><span class="caret"></span><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php

// Render list options (header, right)
$m_users_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<tbody>
<?php
if ($m_users->ExportAll && $m_users->Export <> "") {
	$m_users_list->StopRec = $m_users_list->TotalRecs;
} else {

	// Set the last record to display
	if ($m_users_list->TotalRecs > $m_users_list->StartRec + $m_users_list->DisplayRecs - 1)
		$m_users_list->StopRec = $m_users_list->StartRec + $m_users_list->DisplayRecs - 1;
	else
		$m_users_list->StopRec = $m_users_list->TotalRecs;
}
$m_users_list->RecCnt = $m_users_list->StartRec - 1;
if ($m_users_list->Recordset && !$m_users_list->Recordset->EOF) {
	$m_users_list->Recordset->MoveFirst();
	$bSelectLimit = $m_users_list->UseSelectLimit;
	if (!$bSelectLimit && $m_users_list->StartRec > 1)
		$m_users_list->Recordset->Move($m_users_list->StartRec - 1);
} elseif (!$m_users->AllowAddDeleteRow && $m_users_list->StopRec == 0) {
	$m_users_list->StopRec = $m_users->GridAddRowCount;
}

// Initialize aggregate
$m_users->RowType = EW_ROWTYPE_AGGREGATEINIT;
$m_users->ResetAttrs();
$m_users_list->RenderRow();
while ($m_users_list->RecCnt < $m_users_list->StopRec) {
	$m_users_list->RecCnt++;
	if (intval($m_users_list->RecCnt) >= intval($m_users_list->StartRec)) {
		$m_users_list->RowCnt++;

		// Set up key count
		$m_users_list->KeyCount = $m_users_list->RowIndex;

		// Init row class and style
		$m_users->ResetAttrs();
		$m_users->CssClass = "";
		if ($m_users->CurrentAction == "gridadd") {
		} else {
			$m_users_list->LoadRowValues($m_users_list->Recordset); // Load row values
		}
		$m_users->RowType = EW_ROWTYPE_VIEW; // Render view

		// Set up row id / data-rowindex
		$m_users->RowAttrs = array_merge($m_users->RowAttrs, array('data-rowindex'=>$m_users_list->RowCnt, 'id'=>'r' . $m_users_list->RowCnt . '_m_users', 'data-rowtype'=>$m_users->RowType));

		// Render row
		$m_users_list->RenderRow();

		// Render list options
		$m_users_list->RenderListOptions();
?>
	<tr<?php echo $m_users->RowAttributes() ?>>
<?php

// Render list options (body, left)
$m_users_list->ListOptions->Render("body", "left", $m_users_list->RowCnt);
?>
	<?php if ($m_users->USER_ID->Visible) { // USER_ID ?>
		<td data-name="USER_ID"<?php echo $m_users->USER_ID->CellAttributes() ?>>
<span id="el<?php echo $m_users_list->RowCnt ?>_m_users_USER_ID" class="m_users_USER_ID">
<span<?php echo $m_users->USER_ID->ViewAttributes() ?>>
<?php echo $m_users->USER_ID->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($m_users->USER_NAME->Visible) { // USER_NAME ?>
		<td data-name="USER_NAME"<?php echo $m_users->USER_NAME->CellAttributes() ?>>
<span id="el<?php echo $m_users_list->RowCnt ?>_m_users_USER_NAME" class="m_users_USER_NAME">
<span<?php echo $m_users->USER_NAME->ViewAttributes() ?>>
<?php echo $m_users->USER_NAME->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($m_users->PASSWD->Visible) { // PASSWD ?>
		<td data-name="PASSWD"<?php echo $m_users->PASSWD->CellAttributes() ?>>
<span id="el<?php echo $m_users_list->RowCnt ?>_m_users_PASSWD" class="m_users_PASSWD">
<span<?php echo $m_users->PASSWD->ViewAttributes() ?>>
<?php echo $m_users->PASSWD->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($m_users->_EMAIL->Visible) { // EMAIL ?>
		<td data-name="_EMAIL"<?php echo $m_users->_EMAIL->CellAttributes() ?>>
<span id="el<?php echo $m_users_list->RowCnt ?>_m_users__EMAIL" class="m_users__EMAIL">
<span<?php echo $m_users->_EMAIL->ViewAttributes() ?>>
<?php echo $m_users->_EMAIL->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($m_users->IS_ACTIVE->Visible) { // IS_ACTIVE ?>
		<td data-name="IS_ACTIVE"<?php echo $m_users->IS_ACTIVE->CellAttributes() ?>>
<span id="el<?php echo $m_users_list->RowCnt ?>_m_users_IS_ACTIVE" class="m_users_IS_ACTIVE">
<span<?php echo $m_users->IS_ACTIVE->ViewAttributes() ?>>
<?php echo $m_users->IS_ACTIVE->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($m_users->USER_LEVEL->Visible) { // USER_LEVEL ?>
		<td data-name="USER_LEVEL"<?php echo $m_users->USER_LEVEL->CellAttributes() ?>>
<span id="el<?php echo $m_users_list->RowCnt ?>_m_users_USER_LEVEL" class="m_users_USER_LEVEL">
<span<?php echo $m_users->USER_LEVEL->ViewAttributes() ?>>
<?php echo $m_users->USER_LEVEL->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($m_users->SESSION_ID->Visible) { // SESSION_ID ?>
		<td data-name="SESSION_ID"<?php echo $m_users->SESSION_ID->CellAttributes() ?>>
<span id="el<?php echo $m_users_list->RowCnt ?>_m_users_SESSION_ID" class="m_users_SESSION_ID">
<span<?php echo $m_users->SESSION_ID->ViewAttributes() ?>>
<?php echo $m_users->SESSION_ID->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($m_users->LAST_LOGIN->Visible) { // LAST_LOGIN ?>
		<td data-name="LAST_LOGIN"<?php echo $m_users->LAST_LOGIN->CellAttributes() ?>>
<span id="el<?php echo $m_users_list->RowCnt ?>_m_users_LAST_LOGIN" class="m_users_LAST_LOGIN">
<span<?php echo $m_users->LAST_LOGIN->ViewAttributes() ?>>
<?php echo $m_users->LAST_LOGIN->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($m_users->LAST_LOGOUT->Visible) { // LAST_LOGOUT ?>
		<td data-name="LAST_LOGOUT"<?php echo $m_users->LAST_LOGOUT->CellAttributes() ?>>
<span id="el<?php echo $m_users_list->RowCnt ?>_m_users_LAST_LOGOUT" class="m_users_LAST_LOGOUT">
<span<?php echo $m_users->LAST_LOGOUT->ViewAttributes() ?>>
<?php echo $m_users->LAST_LOGOUT->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($m_users->DEVICE_ID->Visible) { // DEVICE_ID ?>
		<td data-name="DEVICE_ID"<?php echo $m_users->DEVICE_ID->CellAttributes() ?>>
<span id="el<?php echo $m_users_list->RowCnt ?>_m_users_DEVICE_ID" class="m_users_DEVICE_ID">
<span<?php echo $m_users->DEVICE_ID->ViewAttributes() ?>>
<?php echo $m_users->DEVICE_ID->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($m_users->INFO->Visible) { // INFO ?>
		<td data-name="INFO"<?php echo $m_users->INFO->CellAttributes() ?>>
<span id="el<?php echo $m_users_list->RowCnt ?>_m_users_INFO" class="m_users_INFO">
<span<?php echo $m_users->INFO->ViewAttributes() ?>>
<?php echo $m_users->INFO->ListViewValue() ?></span>
</span>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$m_users_list->ListOptions->Render("body", "right", $m_users_list->RowCnt);
?>
	</tr>
<?php
	}
	if ($m_users->CurrentAction <> "gridadd")
		$m_users_list->Recordset->MoveNext();
}
?>
</tbody>
</table>
<?php } ?>
<?php if ($m_users->CurrentAction == "") { ?>
<input type="hidden" name="a_list" id="a_list" value="">
<?php } ?>
</div>
</form>
<?php

// Close recordset
if ($m_users_list->Recordset)
	$m_users_list->Recordset->Close();
?>
<div class="box-footer ewGridLowerPanel">
<?php if ($m_users->CurrentAction <> "gridadd" && $m_users->CurrentAction <> "gridedit") { ?>
<form name="ewPagerForm" class="ewForm form-inline ewPagerForm" action="<?php echo ew_CurrentPage() ?>">
<?php if (!isset($m_users_list->Pager)) $m_users_list->Pager = new cPrevNextPager($m_users_list->StartRec, $m_users_list->DisplayRecs, $m_users_list->TotalRecs, $m_users_list->AutoHidePager) ?>
<?php if ($m_users_list->Pager->RecordCount > 0 && $m_users_list->Pager->Visible) { ?>
<div class="ewPager">
<span><?php echo $Language->Phrase("Page") ?>&nbsp;</span>
<div class="ewPrevNext"><div class="input-group">
<div class="input-group-btn">
<!--first page button-->
	<?php if ($m_users_list->Pager->FirstButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerFirst") ?>" href="<?php echo $m_users_list->PageUrl() ?>start=<?php echo $m_users_list->Pager->FirstButton->Start ?>"><span class="icon-first ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerFirst") ?>"><span class="icon-first ewIcon"></span></a>
	<?php } ?>
<!--previous page button-->
	<?php if ($m_users_list->Pager->PrevButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerPrevious") ?>" href="<?php echo $m_users_list->PageUrl() ?>start=<?php echo $m_users_list->Pager->PrevButton->Start ?>"><span class="icon-prev ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerPrevious") ?>"><span class="icon-prev ewIcon"></span></a>
	<?php } ?>
</div>
<!--current page number-->
	<input class="form-control input-sm" type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $m_users_list->Pager->CurrentPage ?>">
<div class="input-group-btn">
<!--next page button-->
	<?php if ($m_users_list->Pager->NextButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerNext") ?>" href="<?php echo $m_users_list->PageUrl() ?>start=<?php echo $m_users_list->Pager->NextButton->Start ?>"><span class="icon-next ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerNext") ?>"><span class="icon-next ewIcon"></span></a>
	<?php } ?>
<!--last page button-->
	<?php if ($m_users_list->Pager->LastButton->Enabled) { ?>
	<a class="btn btn-default btn-sm" title="<?php echo $Language->Phrase("PagerLast") ?>" href="<?php echo $m_users_list->PageUrl() ?>start=<?php echo $m_users_list->Pager->LastButton->Start ?>"><span class="icon-last ewIcon"></span></a>
	<?php } else { ?>
	<a class="btn btn-default btn-sm disabled" title="<?php echo $Language->Phrase("PagerLast") ?>"><span class="icon-last ewIcon"></span></a>
	<?php } ?>
</div>
</div>
</div>
<span>&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $m_users_list->Pager->PageCount ?></span>
</div>
<?php } ?>
<?php if ($m_users_list->Pager->RecordCount > 0) { ?>
<div class="ewPager ewRec">
	<span><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $m_users_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $m_users_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $m_users_list->Pager->RecordCount ?></span>
</div>
<?php } ?>
</form>
<?php } ?>
<div class="ewListOtherOptions">
<?php
	foreach ($m_users_list->OtherOptions as &$option)
		$option->Render("body", "bottom");
?>
</div>
<div class="clearfix"></div>
</div>
</div>
<?php } ?>
<?php if ($m_users_list->TotalRecs == 0 && $m_users->CurrentAction == "") { // Show other options ?>
<div class="ewListOtherOptions">
<?php
	foreach ($m_users_list->OtherOptions as &$option) {
		$option->ButtonClass = "";
		$option->Render("body", "");
	}
?>
</div>
<div class="clearfix"></div>
<?php } ?>
<script type="text/javascript">
fm_userslistsrch.FilterList = <?php echo $m_users_list->GetFilterList() ?>;
fm_userslistsrch.Init();
fm_userslist.Init();
</script>
<?php
$m_users_list->ShowPageFooter();
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
?>
<script type="text/javascript">

// Write your table-specific startup script here
// document.write("page loaded");

</script>
<?php include_once "footer.php" ?>
<?php
$m_users_list->Page_Terminate();
?>
