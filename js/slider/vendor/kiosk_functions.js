// Kiosk API of Kiosk Pro Plus (9.3.1.8665)

if (typeof(___kp_executeURL) !== "function")
{
	// Common JS-ObjC-Bridge API:
	function ___kp_executeURL(url)
	{
		var iframe = document.createElement("IFRAME");
		iframe.setAttribute("src", url);
		document.documentElement.appendChild(iframe);
		iframe.parentNode.removeChild(iframe);
		iframe = null;
	}
}

// Kiosk Version API:
if (typeof(kp_VersionAPI_requestFullVersion) !== "function")
{
	function kp_VersionAPI_requestFullVersion(callback)
	{
		___kp_executeURL("kioskpro://kp_VersionAPI_requestFullVersion?" + encodeURIComponent(callback));
	}
}


if (typeof(kp_VersionAPI_requestMainVersion) !== "function")
{
	function kp_VersionAPI_requestMainVersion(callback)
	{
		___kp_executeURL("kioskpro://kp_VersionAPI_requestMainVersion?" + encodeURIComponent(callback));
	}
}


if (typeof(kp_VersionAPI_requestBuildNumber) !== "function")
{
	function kp_VersionAPI_requestBuildNumber(callback)
	{
		___kp_executeURL("kioskpro://kp_VersionAPI_requestBuildNumber?" + encodeURIComponent(callback));
	}
}


if (typeof(kp_VersionAPI_requestProductName) !== "function")
{
	function kp_VersionAPI_requestProductName(callback)
	{
		___kp_executeURL("kioskpro://kp_VersionAPI_requestProductName?" + encodeURIComponent(callback));
	}
}


if (typeof(kp_VersionAPI_requestProductNameWithFullVersion) !== "function")
{
	function kp_VersionAPI_requestProductNameWithFullVersion(callback)
	{
		___kp_executeURL("kioskpro://kp_VersionAPI_requestProductNameWithFullVersion?" + encodeURIComponent(callback));
	}
}


// Kiosk Accessibility API:
if (typeof(kp_AccessibilityAPI_isVoiceOverRunning) !== "function")
{
	function kp_AccessibilityAPI_isVoiceOverRunning(callback)
	{
		___kp_executeURL("kioskpro://kp_AccessibilityAPI_isVoiceOverRunning?" + encodeURIComponent(callback));
	}
}


// Identification API:
if (typeof(kp_requestKioskId) !== "function")
{
	function kp_requestKioskId(callback)
	{
		___kp_executeURL("kioskpro://kp_requestKioskId?" + encodeURIComponent(callback));
	}
}


if (typeof(kp_Identification_getGroupIDs) !== "function")
{
	function kp_Identification_getGroupIDs()
	{
		___kp_executeURL("kioskpro://kp_Identification_getGroupIDs");
	}
}


// File API:
if (typeof(writeToFile) !== "function")
{
	function writeToFile(fileName,data,callback)
	{
		___kp_executeURL("kioskpro://writeToFile?" + encodeURIComponent(fileName) + "&" + encodeURIComponent(data) + "&" + encodeURIComponent(callback));
	}
}


if (typeof(fileExists) !== "function")
{
	function fileExists(filename,callback)
	{
		___kp_executeURL("kioskpro://fileExists?" + encodeURIComponent(filename) + "&" + encodeURIComponent(callback));
	}
}


if (typeof(deleteFile) !== "function")
{
	function deleteFile(filename,callback)
	{
		___kp_executeURL("kioskpro://deleteFile?" + encodeURIComponent(filename) + "&" + encodeURIComponent(callback));
	}
}


if (typeof(kp_FileAPI_renameFile) !== "function")
{
	function kp_FileAPI_renameFile(oldFilename,newFilename,callback)
	{
		___kp_executeURL("kioskpro://kp_FileAPI_renameFile?" + encodeURIComponent(oldFilename) + "&" + encodeURIComponent(newFilename) + "&" + encodeURIComponent(callback));
	}
}


if (typeof(kp_FileAPI_base64FromFile) !== "function")
{
	function kp_FileAPI_base64FromFile(filename,callback)
	{
		___kp_executeURL("kioskpro://kp_FileAPI_base64FromFile?" + encodeURIComponent(filename) + "&" + encodeURIComponent(callback));
	}
}


// Photo & Video API:
if (typeof(saveScreenToPng) !== "function")
{
	function saveScreenToPng(filename,x,y,width,height,callback)
	{
		___kp_executeURL("kioskpro://saveScreenToPng?" + encodeURIComponent(filename) + "&" + encodeURIComponent(x) + "&" + encodeURIComponent(y) + "&" + encodeURIComponent(width) + "&" + encodeURIComponent(height) + "&" + encodeURIComponent(callback));
	}
}


if (typeof(kp_PhotoVideo_setCameraType) !== "function")
{
	function kp_PhotoVideo_setCameraType(shouldUseFrontCamera,callback)
	{
		___kp_executeURL("kioskpro://kp_PhotoVideo_setCameraType?" + encodeURIComponent(shouldUseFrontCamera) + "&" + encodeURIComponent(callback));
	}
}


if (typeof(kp_PhotoVideo_getCameraType) !== "function")
{
	function kp_PhotoVideo_getCameraType(callback)
	{
		___kp_executeURL("kioskpro://kp_PhotoVideo_getCameraType?" + encodeURIComponent(callback));
	}
}


if (typeof(takePhotoToFile) !== "function")
{
	function takePhotoToFile(filename,callback)
	{
		___kp_executeURL("kioskpro://takePhotoToFile?" + encodeURIComponent(filename) + "&" + encodeURIComponent(callback));
	}
}


if (typeof(kp_PhotoVideo_takePhotoToFileResize) !== "function")
{
	function kp_PhotoVideo_takePhotoToFileResize(filename,callback,photoWidthPxls,photoHeightPxls)
	{
		___kp_executeURL("kioskpro://kp_PhotoVideo_takePhotoToFileResize?" + encodeURIComponent(filename) + "&" + encodeURIComponent(callback) + "&" + encodeURIComponent(photoWidthPxls) + "&" + encodeURIComponent(photoHeightPxls));
	}
}


if (typeof(takePhotoWithCountdownToFile) !== "function")
{
	function takePhotoWithCountdownToFile(filename,callback,counter,message,showingTime)
	{
		___kp_executeURL("kioskpro://takePhotoWithCountdownToFile?" + encodeURIComponent(filename) + "&" + encodeURIComponent(callback) + "&" + encodeURIComponent(counter) + "&" + encodeURIComponent(message) + "&" + encodeURIComponent(showingTime));
	}
}


if (typeof(kp_PhotoVideo_takePhotoWithCountdownToFileResize) !== "function")
{
	function kp_PhotoVideo_takePhotoWithCountdownToFileResize(filename,callback,counter,message,showingTime,photoWidthPxls,photoHeightPxls)
	{
		___kp_executeURL("kioskpro://kp_PhotoVideo_takePhotoWithCountdownToFileResize?" + encodeURIComponent(filename) + "&" + encodeURIComponent(callback) + "&" + encodeURIComponent(counter) + "&" + encodeURIComponent(message) + "&" + encodeURIComponent(showingTime) + "&" + encodeURIComponent(photoWidthPxls) + "&" + encodeURIComponent(photoHeightPxls));
	}
}


if (typeof(takeVideoToFile) !== "function")
{
	function takeVideoToFile(filename,callback)
	{
		___kp_executeURL("kioskpro://takeVideoToFile?" + encodeURIComponent(filename) + "&" + encodeURIComponent(callback));
	}
}


if (typeof(kp_PhotoVideo_takeVideoWithCountdown) !== "function")
{
	function kp_PhotoVideo_takeVideoWithCountdown(filename,callback,intervalBeforeStart,recordingTime,showRecordingCountdownTimer,successMessage)
	{
		___kp_executeURL("kioskpro://kp_PhotoVideo_takeVideoWithCountdown?" + encodeURIComponent(filename) + "&" + encodeURIComponent(callback) + "&" + encodeURIComponent(intervalBeforeStart) + "&" + encodeURIComponent(recordingTime) + "&" + encodeURIComponent(showRecordingCountdownTimer) + "&" + encodeURIComponent(successMessage));
	}
}


if (typeof(kp_PhotoVideo_takeVideoWithEndingByTouchingScreen) !== "function")
{
	function kp_PhotoVideo_takeVideoWithEndingByTouchingScreen(filename,callback,intervalBeforeStart,maxRecordingTime,messageDuringRecording,showRecordingTimer,successMessage)
	{
		___kp_executeURL("kioskpro://kp_PhotoVideo_takeVideoWithEndingByTouchingScreen?" + encodeURIComponent(filename) + "&" + encodeURIComponent(callback) + "&" + encodeURIComponent(intervalBeforeStart) + "&" + encodeURIComponent(maxRecordingTime) + "&" + encodeURIComponent(messageDuringRecording) + "&" + encodeURIComponent(showRecordingTimer) + "&" + encodeURIComponent(successMessage));
	}
}


// Memory & Privacy API:
if (typeof(kp_Browser_clearCookies) !== "function")
{
	function kp_Browser_clearCookies()
	{
		___kp_executeURL("kioskpro://kp_Browser_clearCookies");
	}
}


if (typeof(kp_Browser_clearCache) !== "function")
{
	function kp_Browser_clearCache()
	{
		___kp_executeURL("kioskpro://kp_Browser_clearCache");
	}
}


if (typeof(kp_Browser_clearLocalStorage) !== "function")
{
	function kp_Browser_clearLocalStorage()
	{
		___kp_executeURL("kioskpro://kp_Browser_clearLocalStorage");
	}
}


// Dropbox API:
if (typeof(kp_DBXSyncManager_sync) !== "function")
{
	function kp_DBXSyncManager_sync()
	{
		___kp_executeURL("kioskpro://kp_DBXSyncManager_sync");
	}
}


if (typeof(kp_DBXSyncManager_stopObservingChangesOfType) !== "function")
{
	function kp_DBXSyncManager_stopObservingChangesOfType(typeOfChanges)
	{
		___kp_executeURL("kioskpro://kp_DBXSyncManager_stopObservingChangesOfType?" + encodeURIComponent(typeOfChanges));
	}
}


if (typeof(kp_DBXSyncManager_startObservingChangesOfType) !== "function")
{
	function kp_DBXSyncManager_startObservingChangesOfType(typeOfChanges)
	{
		___kp_executeURL("kioskpro://kp_DBXSyncManager_startObservingChangesOfType?" + encodeURIComponent(typeOfChanges));
	}
}


if (typeof(kp_DBXSyncManager_getTypeOfObservingChanges) !== "function")
{
	function kp_DBXSyncManager_getTypeOfObservingChanges(callback)
	{
		___kp_executeURL("kioskpro://kp_DBXSyncManager_getTypeOfObservingChanges?" + encodeURIComponent(callback));
	}
}


// AirPrinter API:
if (typeof(kp_AirPrinter_requestStateOfSupporting) !== "function")
{
	function kp_AirPrinter_requestStateOfSupporting()
	{
		___kp_executeURL("kioskpro://kp_AirPrinter_requestStateOfSupporting");
	}
}


if (typeof(kp_AirPrinter_print) !== "function")
{
	function kp_AirPrinter_print()
	{
		___kp_executeURL("kioskpro://kp_AirPrinter_print");
	}
}


if (typeof(kp_AirPrinter_printPdf) !== "function")
{
	function kp_AirPrinter_printPdf(filename)
	{
		___kp_executeURL("kioskpro://kp_AirPrinter_printPdf?" + encodeURIComponent(filename));
	}
}


// Common Printer API:
if (typeof(print) !== "function")
{
	function print()
	{
		___kp_executeURL("kioskpro://print");
	}
}


// Idle Timer API:
if (typeof(kp_IdleTimer_fire) !== "function")
{
	function kp_IdleTimer_fire()
	{
		___kp_executeURL("kioskpro://kp_IdleTimer_fire");
	}
}


// KioWare API:
if (typeof(kp_KioWare_closeCurrentSession) !== "function")
{
	function kp_KioWare_closeCurrentSession()
	{
		___kp_executeURL("kioskpro://kp_KioWare_closeCurrentSession");
	}
}


if (typeof(kp_KioWare_registerNavigation) !== "function")
{
	function kp_KioWare_registerNavigation(url,pageTitle,callback)
	{
		___kp_executeURL("kioskpro://kp_KioWare_registerNavigation?" + encodeURIComponent(url) + "&" + encodeURIComponent(pageTitle) + "&" + encodeURIComponent(callback));
	}
}


// Zapier API:
if (typeof(kp_Zapier_sendNotificationToZap) !== "function")
{
	function kp_Zapier_sendNotificationToZap(urlOfZap,data,callback)
	{
		___kp_executeURL("kioskpro://kp_Zapier_sendNotificationToZap?" + encodeURIComponent(urlOfZap) + "&" + encodeURIComponent(data) + "&" + encodeURIComponent(callback));
	}
}


// Autonomous Single App Mode API:
if (typeof(kp_AutonomousSingleAppModeAPI_startSession) !== "function")
{
	function kp_AutonomousSingleAppModeAPI_startSession(silently)
	{
		___kp_executeURL("kioskpro://kp_AutonomousSingleAppModeAPI_startSession?" + encodeURIComponent(silently));
	}
}


if (typeof(kp_AutonomousSingleAppModeAPI_endSession) !== "function")
{
	function kp_AutonomousSingleAppModeAPI_endSession(silently)
	{
		___kp_executeURL("kioskpro://kp_AutonomousSingleAppModeAPI_endSession?" + encodeURIComponent(silently));
	}
}


// Geolocation API:
if (typeof(kp_Geolocation_requestLocation) !== "function")
{
	function kp_Geolocation_requestLocation(callback)
	{
		___kp_executeURL("kioskpro://kp_Geolocation_requestLocation?" + encodeURIComponent(callback));
	}
}


// Guided Access API:
if (typeof(kp_GuidedAccess_requestStatus) !== "function")
{
	function kp_GuidedAccess_requestStatus()
	{
		___kp_executeURL("kioskpro://kp_GuidedAccess_requestStatus");
	}
}


// Synthesized Speach API:
if (typeof(kp_Speech_speak) !== "function")
{
	function kp_Speech_speak(speechString,speechUtteranceConfig)
	{
		___kp_executeURL("kioskpro://kp_Speech_speak?" + encodeURIComponent(speechString) + "&" + encodeURIComponent(speechUtteranceConfig));
	}
}


if (typeof(kp_Speech_stop) !== "function")
{
	function kp_Speech_stop()
	{
		___kp_executeURL("kioskpro://kp_Speech_stop");
	}
}


if (typeof(kp_Speech_pause) !== "function")
{
	function kp_Speech_pause()
	{
		___kp_executeURL("kioskpro://kp_Speech_pause");
	}
}


if (typeof(kp_Speech_continue) !== "function")
{
	function kp_Speech_continue()
	{
		___kp_executeURL("kioskpro://kp_Speech_continue");
	}
}


if (typeof(kp_Speech_requestCurrentLanguageCode) !== "function")
{
	function kp_Speech_requestCurrentLanguageCode(callback)
	{
		___kp_executeURL("kioskpro://kp_Speech_requestCurrentLanguageCode?" + encodeURIComponent(callback));
	}
}


if (typeof(kp_Speech_requestListOfLanguageCodes) !== "function")
{
	function kp_Speech_requestListOfLanguageCodes(callback)
	{
		___kp_executeURL("kioskpro://kp_Speech_requestListOfLanguageCodes?" + encodeURIComponent(callback));
	}
}


if (typeof(kp_Speech_requestListOfVoiceIdentifiers) !== "function")
{
	function kp_Speech_requestListOfVoiceIdentifiers(callback)
	{
		___kp_executeURL("kioskpro://kp_Speech_requestListOfVoiceIdentifiers?" + encodeURIComponent(callback));
	}
}



// Set hooks are available:
window.kioskpro_hooks_available = 1;