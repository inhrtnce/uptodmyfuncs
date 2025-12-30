<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
  <!--CUSTOMER SERVICE-->
<div id="customerservice">
<div id="customerservicecontainer" style="display: none">
<!--EXIT BUTTONS-->
<div id="allexitbuttonsforcustomerservice">
<!--exit customer service buttons div-->
<div class="exitcustomerservicebuttonsdiv" id="exitcustomerservicebuttonsdiv">
<p class="lndexitcustomerservicebutton-p"><button onclick="toggleLndContactCustomerService()" class="lndexitcustomerservicebutton"><i class="fa-solid fa-xmark"></i></button></p>
<p class="exitcustomerservicebutton-p"><button onclick="toggleContactCustomerService()" class="exitcustomerservicebutton"><i class="fa-solid fa-xmark"></i></button></p>
</div><!--exit buttonsdiv-->
<!--exit customer service button for Account Security alert-->
<div class="exitcustomerservicebuttonsdiv"  id="exitcustomerservicebuttonssecurityalert" style="display: none;">
<p class="lndexitcustomerservicebutton-p"><button onclick="logOut()" class="lndexitcustomerservicebutton"><i class="fa-solid fa-xmark"></i></button></p>
<p class="exitcustomerservicebutton-p"><button onclick="logOut()" class="exitcustomerservicebutton"><i class="fa-solid fa-xmark"></i></button></p>
</div><!--exit button account security alert-->
<!--exit customer service buttons for select an option div-->
<div class="exitcustomerservicebuttonsdiv" id="exitcustomerservicebuttonsforselectanoptiondiv" style="display: none;">
<p class="lndexitcustomerservicebutton-p"><button onclick="exitLndCustomerServiceforSelectanOption()" class="lndexitcustomerservicebutton"><i class="fa-solid fa-xmark"></i></button></p>
<p class="exitcustomerservicebutton-p"><button onclick="exitCustomerServiceforSelectanOption()" class="exitcustomerservicebutton"><i class="fa-solid fa-xmark"></i></button></p>
</div><!--exit buttons for select an option div-->
</div><!--EXIT BUTTONS-->

<div class="breachdivforlndandportraitcustomersupport">
<!--FG GRANT PROFILE-->
<div class="lndgrantstatsdivincustomersupport" id="fggrantstatspincustomersupportdivfixed">
<p class="exitfggrantprofileviewinportraitbutton-p"><button onclick="exitFGProfileViewinPortraitCustomerSupport()" class="exitfggrantprofileviewinportraitbutton"><i class="fa-solid fa-xmark"></i></button></p>
<div class="lndgrantstatspincustomersupportdiv">
<p class="lndgrantstatspincustomersupport"><i class="fa-solid fa-people-group"></i></p>
<div class="lndgrantstatsbellandmembershipincustomersupportdiv">
<p class="lndgrantstatsnotificationincustomersupport"><button  class="lndgrantstatsnotificationincustomersupportbellbtn" onclick="displayPopupNotificationUpdateInCustomerService()"><i class="fa-regular fa-bell"></i></button></p><p class="lndgrantstatsnotificationincustomersupportbellbtnplus" id="plusbuttonincustomerservicebellnotification"><button onclick="displayPopupNotificationUpdateInCustomerService()">+</button></p>
<p class="lndgrantstatsnotificationincustomersupport"><button class="lndgrantstatsnotificationincustomersupportbtn" onclick="displayPopupMembershipUpdateInCustomerService()">membership</button></p>
<p class="customerservicemembershipnotificationpopup" id="youhaveturnonnoitificationupdatescustomerservice" style="display: none;">you have turn on notification updates</p>
<p class="customerservicemembershipnotificationpopup" id="membershipupdatenotificationincustomerservice" style="display: none;">you are a member <i class="fa-solid fa-check"></i></p>
</div>
</div>
<p class="lndgrantstatsptitleincustomersupport">federal government Organization</p>
<div id="federalgovernmentbioandupdatesincustomersupportdiv" class="federalgovernmentbioandupdatesincustomersupportdiv">
<p class="federalgovernmentbioandupdatesincustomersupportp">
<span class="federalgovernmentbioandupdatesincustomersupportbiomessagespan" id="fggrantbiomessageincustomerservice">hello there</span>
</p>
<!---->
<p class="federalgovernmentbioandupdatesincustomersupportp"><span class="federalgovernmentbioandupdatesincustomersupporticons"><i class="fa-solid fa-location-dot"></i></span><span class="federalgovernmentbioandupdatesincustomersupportanswers">all country</span></p>
<!---->
<p class="federalgovernmentbioandupdatesincustomersupportp"><span class="federalgovernmentbioandupdatesincustomersupporticons"><i class="fa-solid fa-link"></i></span><span class="federalgovernmentbioandupdatesincustomersupportanswers">share link</span></p>
<!---->
<p class="federalgovernmentbioandupdatesincustomersupportp"><span class="federalgovernmentbioandupdatesincustomersupporticons"><i class="fa-solid fa-calendar-days"></i></span><span class="federalgovernmentbioandupdatesincustomersupportanswers"><span id="newfundedparticipantsupdatetodayincustomerservice">participants</span> <span>new funded participants</span> <span>recently</span></span></p>
</div>
<p id="sorrywekeepourmembersprivateincs" class="sorrywekeepourmembersprivateincs" style="display: none;"><button onclick="youCantViewMembersItIsPrivate()">sorry, you can't view member personal profile, we keep our members private.</button></p>
<div class="lndmembersandparticipantdiv">
<div class="lndmemberdivcs">
<p class="lndmembersandparticipantp"><span  class="lndmembersandparticipantspan">897</span><span  class="lndmembersandparticipantk">K</span></p>
<p class="lndmembersandparticipantmembers"><button onclick="youCantViewMembersItIsPrivate()">members</button></p>
</div><!---->
<div class="lndmemberdivcs">
<p class="lndmembersandparticipantp"><span  class="lndmembersandparticipantspan">540</span><span  class="lndmembersandparticipantk">K</span></p>
<p class="lndmembersandparticipantmembers"><button onclick="youCantViewMembersItIsPrivate()">participants</button></p>
</div><!---->
<div class="lndmemberdivcs">
<p class="lndmembersandparticipantp"><span  class="lndmembersandparticipantspan">217</span><span  class="lndmembersandparticipantk">K</span></p>
<p class="lndmembersandparticipantmembers"><button onclick="youCantViewMembersItIsPrivate()">funded</button></p>
</div><!---->
</div>
<div class="membersyoumayknowaroundyouprofilediv">
<div class="membersyoumayknowaroundyouprofilepic">
<!---->
<button onclick="youCantViewMembersItIsPrivate()"><p id="randommembersaroundyou-firstletters1incs" class="membersyoumayknowaroundyouprofile-p membersyoumayknowaroundyouprofile-p1"></p></button>
<!---->
<button onclick="youCantViewMembersItIsPrivate()"><p id="randommembersaroundyou-firstletters2incs" class="membersyoumayknowaroundyouprofile-p membersyoumayknowaroundyouprofile-p1"></p></button>
<!---->
<button onclick="youCantViewMembersItIsPrivate()"><p id="randommembersaroundyou-firstletters3incs" class="membersyoumayknowaroundyouprofile-p"></p></button>
</div>
<p class="followedby-incs"><span class="membersaroundyou-incs">members around you</span><button onclick="youCantViewMembersItIsPrivate()"><span id="randommmemberaround-fullname1incs" class="membersyoumayknowaroundyoufullname-p"></span>,</button><button onclick="youCantViewMembersItIsPrivate()"><span id="randommmemberaround-fullname2incs" class="membersyoumayknowaroundyoufullname-p"></span>,</button><button onclick="youCantViewMembersItIsPrivate()"><span id="randommmemberaround-fullname3incs" class="membersyoumayknowaroundyoufullname-p"></span></button></p>
</div>
</div><!--grant profile div-->

<!--CUSTOMER SUPPORT div-->
<div class="customersupportdiv">
<!---->
<!--Header and profiles section-->
<div id="customersupportprofileswitchnamebioheadersection" class="customersupportprofileswitchnamebioheadersection">
<div class="customersupportprofile-div">
<!--profile-->
<div class="customersupportprofile-p" id="customersupportprofile-p"><button><img src="gif/customer service female profile.jpg"  id="customersupportprofile-img"></button><p class="customersupportprofileactivedot" id="customersupportprofileactivedot"><span id="customersupportprofileactivedotspan" style="display: none;">.</span></p>
</div><!--profile picture-->
<!--switch-->
<div class="customersupportprofileswitch-div">
<p class="customersupportprofileswitch-p"><button onclick="switchCustomerSupportProfilesAndFg()" id="customersupportprofileswitchbutton"><i class="fa-solid fa-repeat"></i></button></p>
</div><!--switch-->
</div>
<!--Customer support and FG profiles switching-->
<div class="switchprofilesbetweencustomersupportandfggrant" id="switchprofilesbetweencustomersupportandfggrant" style="display: none;">
<p class="exit-switchprofilesbetweencustomersupportandfggrantbutton-p"><button onclick="switchCustomerSupportProfilesAndFg()"><i class="fa-solid fa-xmark"></i></button></p>
<!---->
<div class="switchprofilebetweencsandfggrant-div" onclick="viewFGProfileinPortraitCustomerSupport()">
<p class="switchprofilebetweencsandfggrant-p"><button class="fa-people-groupbutton"><i class="fa-solid fa-people-group"></i></button></p>
<p class="switchprofilebetweencsandfggrant-p"><button>federal government grant organization</button></p>
<p class="switchprofilebetweencsandfggrant-p"><button class="letsresolvebetweencsandfggrant">Grant empowerment services.</button></p>
</div>
<!---->
<div class="switchprofilebetweencsandfggrant-div" onclick="swapCustomerSupportGender2Male()" id="switchprofilebetweenmalecsandfggrant-div">
<p class="switchprofilebetweencsandfggrant-p"><button><img src="gif/customer service male profile.jpg"></button></p>
<p class="switchprofilebetweencsandfggrant-p"><button>male Customer support</button></p>
<p class="switchprofilebetweencsandfggrant-p"><button class="letsresolvebetweencsandfggrant">let's resolve your issue together!</button></p>
</div>
<div class="activenowmessageupdateforsupport" id="activenowstatusupdateformalesupport" style="display: none;"><p class="activenowmessageupdateforsupport-p">Active now</p></div>
<!---->
<div class="switchprofilebetweencsandfggrant-div" onclick="swapCustomerSupportGender2Female()" id="switchprofilebetweenfemalecsandfggrant-div">
<p class="switchprofilebetweencsandfggrant-p"><button><img src="gif/customer service female profile.jpg"></button></p>
<p class="switchprofilebetweencsandfggrant-p"><button>female Customer support</button></p>
<p class="switchprofilebetweencsandfggrant-p"><button class="letsresolvebetweencsandfggrant">let's resolve your issue together!</button></p>
</div>
<div class="activenowmessageupdateforsupport" id="activenowstatusupdateforfemalesupport" style="display: none;"><p class="activenowmessageupdateforsupport-p">Active now</p></div>
<!---->
</div><!--switch profiles-->

<p class="customersupportprofilename-p">Customer support</p>
<p class="customersupportprofilebiomessage-p">Let's resolve your issues together!</p>
</div><!--header and profiles-->

<!--CHAT BOX BLOCK-->
<div class="customersupportchatboxdiv" id="customersupportchatboxdiv">
<div class="customersupportchatboxpaddingdiv">

<!--confirm if this is you details div-->
<div id="confirmingmemberinformationdetailsdivdisplay">
<div class="memberdetailsconfirmationincsboxdivflex">
<div class="memberdetailsconfirmationincsboxdiv">
<div class="memberdetailsconfirmationiconincsbox-div"><p class="memberdetailsconfirmationiconincsbox-p"><i class="fa-regular fa-user"></i></p></div>
<div class="memberdetailsconfirmationnameandemailincsbox-div">
<p class="memberdetailsconfirmationnametitleincsbox-p">Name:</p>
<p class="memberdetailsconfirmationnameansincsbox-p"><span id="membernameincustomerservicechatbox1">firstname</span> <span id="memberlastnameincustomerservicechatbox1">lastname</span></p>
<p class="memberdetailsconfirmationnametitleincsbox-p">E-mail:</p>
<p class="memberdetailsconfirmationnameansincsbox-p" id="memberemailincustomerservicechatbox1">gmail.com</p>
<p class="memberdetailsconfirmationbuttonincsbox-p"><button  class="memberdetailsconfirmationbuttonincsbox-button" onclick="isThisYouConfirmCheckInCustomerService()">is this you <span  class="memberdetailsconfirmationbuttonincsbox-span"><i class="fa-solid fa-caret-down"></i></span></button></p>
<!--yes and no-->
<div id="isthisyouinconfirmingincustomerchatbox-div" class="isthisyouinconfirmingincustomerchatbox-div" style="display: none;">
<p class="isthisyouinconfirmingincustomerchatbox-p"><button onclick="yesItsMeConfirmDetailsInFemaleCustomerServiceChatBox()" id="yesitsmedetailsconfirmwithfemalesupportbutton">yes, it's me</button> <button onclick="yesItsMeConfirmDetailsInMaleCustomerServiceChatBox()" id="yesitsmedetailsconfirmwithmalesupportbutton" style="display: none;">yes, it's me</button></p>
<p class="isthisyouinconfirmingincustomerchatbox-p"><button onclick="noItsNotMeConfirmDetailsInCustomerServiceChatBox()">No, it's not me</button></p>
<p class="isthisyouinconfirmingarrowupincustomerchatbox-p"><button onclick="isThisYouConfirmCheckInCustomerService()"><i class="fa-solid fa-caret-up"></i></button></p>
</div><!--yes and no, its not me-->
</div><!--confirmation-->
<!--swap support gender in lnd-->
<div id="swapsupportgenderdiv">
<p class="swapcustomersupportgenderp" id="swapcustomersupportgenderdisplay"><button onclick="swapCustomerSupportGender()"><span id="chatwithmalesupportspan">chat with male support</span><span id="chatwithfemalesupportspan" style="display: none;">chat with female support</span></button></p>
<p class="swapcustomersupportgenderp"><button onclick="noNevermindswapCustomerSupportGender()"><span id="nonevermindcustomersupportgenderswap">No, nevermind</span><span id="okgotitcustomersupportgenderswap" style="display: none;">Ok, got it</span></button></p>
</div><!--swap support gender-->
</div></div><!--confirm div-->
</div><!--confirm flexdiv-->

<!--CHAT BOX CONVERSATION MESSAGE SECTION-->
<div id="chatmessageconversationboxdiv" class="chatmessageconversationboxdiv">
<div class="chatmessageconversationboxdiv2" id="chatmessageconversationboxdiv2">
<!--CUSTOMER SUPPORT FIRST RESPONSE-->
<div class="customerservicefirstbotmessageresponsediv">
<!--yes this is me bot response-->
<div id="yesthisismebotmessageresponse" style="display: none;">
<!--messages box-->
<div class="customerservicemessageresponseblockdiv">
<!--MESSAGE BOX1-->
<div id="messageboxandprofilediv1" class="messageboxandprofiledivblock">
<div class="messageboxandprofilediv">
<p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<!---->
<p class="customersupporttextresponsebox-p" id="customersupporttextresponsebox1"> 
  <span class="chat-text-loading" id="chattextloading1"> 
    <span class="text-loading-dot1"></span> 
    <span class="text-loading-dot1"></span> 
    <span class="text-loading-dot1"></span> 
  </span> 
  <span id="customersupportmessageresponsetoyesitsme" style="display: none;">Hi <span class="customersupportspecialtextinresponsebox-span" id="membernameincustomerservicechatbox2">name</span> <span id="iamheretoattendtoallyourissuesmessage1" style="display: none;">i am here to attend to any issues you might be facing</span>
</p>
</div><!--flex-->
</div><!--block-->
<!--MESSAGE BOX2-->
<div id="messageboxandprofilediv2" class="messageboxandprofiledivblock" style="display: none;">
<div class="messageboxandprofilediv">
<p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<p class="customersupporttextresponsebox-p" id="customersupporttextresponsebox2"> 
<span class="chat-text-loading" id="chattextloading2"> 
    <span class="text-loading-dot2"></span> 
    <span class="text-loading-dot2"></span> 
    <span class="text-loading-dot2"></span> 
</span> 
 
<span id="customersupportmessageresponsetoyesitsme2" style="display: none;">To begin, Kindly select an option below</span>
</p>
</div><!--flex-->
</div><!--message box-->
<!---->
</div><!--block-->
<!--messages box-->
</div><!--yes id response-->

<!--No this is not me bot response-->
<div id="nothisisnotmebotmessageresponse" style="display: none;">
<div class="noresponse-customerservicemessageresponseflexdiv">
<div class="noresponse-customersupportprofilepictureinchatconversation"><p class="noresponseimg"><i class="fa-solid fa-triangle-exclamation"></i></p></div>
<p class="noresponse-customersupporttextresponsebox-p">Sorry, we cannot provide  information any further response or information. This is to protect the privacy and security of our member.</p>
</div><!--flex-->
</div><!--No id response-->
</div><!--first response message div-->

<!--SELECT AN OPTION MESSAGE-->
<div id="selectanoptionincustomerservicediv" class="selectanoptionincustomerservicediv" style="display: none;">
<p class="selectanoptionincustomerservicebuttons-p"><button id="depositbuttonincustomerserviceselectanoption" onclick="onclickDepositButtonInCustomerSupportSelectOption()">Deposit</button> <button id="refundbuttonincustomerserviceselectanoption" onclick="onclickRefundButtonInCustomerSupportSelectOption()"style="display: none;">Refund</button></p>
<p class="selectanoptionincustomerservicebuttons-p"><button id="withdrawalbuttonincustomerserviceselectanoption" onclick="onclickWithdrawalsButtonInCustomerSupportSelectOption()" style="display: none;">Withdrawals</button> <button id="transactionshistorybuttonincustomerserviceselectanoption" onclick="onclickTransactionsHistoryButtonInCustomerSupportSelectOption()">Transaction history</button></p>
<p class="selectanoptionincustomerservicebuttons-p"><button id="transactionissuebuttonincustomerserviceselectanoption" onclick="onclickTransactionIssueButtonInCustomerSupportSelectOption()">Transaction issue</button> <button id="accountsettingsbuttonincustomerserviceselectanoption" onclick="onclickAccountLimitsButtonInCustomerSupportSelectOption()">Account Limits</button></p>
<p class="selectanoptionincustomerservicebuttons-p"><button id="mytaxbuttonincustomerserviceselectanoption" onclick="onclickmyTaxChargesButtonInCustomerSupportSelectOption()" style="display: none;">my Tax</button> <button id="directchatbuttonincustomerserviceselectanoption" onclick="directChat()">Direct chat</button></p>
</div><!--select and option div-->
<!--select an option-->

<!--chatbox height fill to set to maxheight-->
<div id="completeandfillchatboxheighttomaxheightdiv" style="display: none;">
<p class="youhaveselectedanoptioninchatboxheight"><span><i class="fa-regular fa-circle-check"></i></span><span id="youhaveselectedanoptionspan">you have selected an option</span><span id="sendamessagespan" style="display: none;">send a message</span></p>
</div><!--chatbox height fill to maxheight-->

<!--OPTION SELECTED MESSAGE DROP TO USER'S SIDE-->
<div id="selectanoptionmessageboxdroptousersidediv">
<!---->
<!--REFUND OPTION MESSAGE ON USER'S SIDE box drop-->
<div id="refundmessagedropboxtouserside" style="display: none;">
<div class="messagedropboxtousersideflexdiv">
<p class="messagedeliveredcheckmark-boxmessage"><i class="fa-solid fa-check-double messagedeliveredcheckmark"></i></p>
<p class="messagedropboxtouserside-boxmessage-p">
<span class="chat-text-loading" id="chattextloading3"> 
  <span class="text-loading-dot3"></span> 
  <span class="text-loading-dot3"></span> 
  <span class="text-loading-dot3"></span> 
</span> 
<span id="refundmessageinsidethedropbox" style="display: none;">Refund</span>
</p>
</div><!--flex div-->
</div><!-- USER SIDE REFUND DROP MESSAGE-->
<!---->

<!---->
<!--DEPOSIT OPTION MESSAGE ON USER'S SIDE box drop-->
<div id="depositmessagedropboxtouserside" style="display: none;">
<div class="messagedropboxtousersideflexdiv">
<p class="messagedeliveredcheckmark-boxmessage"><i class="fa-solid fa-check-double messagedeliveredcheckmark" ></i></p>
<p class="messagedropboxtouserside-boxmessage-p">
<span class="chat-text-loading" id="chattextloading4"> 
  <span class="text-loading-dot4"></span> 
  <span class="text-loading-dot4"></span> 
  <span class="text-loading-dot4"></span> 
</span> 
<span id="depositmessageinsidethedropbox" style="display: none;">Deposit</span>
</p>
</div><!--flex div-->
</div><!-- USER SIDE DEPOSIT DROP MESSAGE-->
<!---->


<!---->
<!--WITHDRAWALS OPTION MESSAGE ON USER'S SIDE box drop-->
<div id="withdrawalsmessagedropboxtouserside" style="display: none;">
<div class="messagedropboxtousersideflexdiv">
<p class="messagedeliveredcheckmark-boxmessage"><i class="fa-solid fa-check-double messagedeliveredcheckmark" ></i></p>
<p class="messagedropboxtouserside-boxmessage-p">
<span class="chat-text-loading" id="chattextloading5"> 
  <span class="text-loading-dot5"></span> 
  <span class="text-loading-dot5"></span> 
  <span class="text-loading-dot5"></span> 
</span> 
<span id="withdrawalsmessageinsidethedropbox" style="display: none;">Withdrawals</span>
</p>
</div><!--flex div-->
</div><!-- USER SIDE WITHDRAWALS DROP MESSAGE-->
<!---->


<!---->
<!--TRANSACTIONS HISTORY OPTION MESSAGE ON USER'S SIDE box drop-->
<div id="transactionhistorymessagedropboxtouserside" style="display: none;">
<div class="messagedropboxtousersideflexdiv">
<p class="messagedeliveredcheckmark-boxmessage"><i class="fa-solid fa-check-double messagedeliveredcheckmark" ></i></p>
<p class="messagedropboxtouserside-boxmessage-p">
<span class="chat-text-loading" id="chattextloading6"> 
  <span class="text-loading-dot6"></span> 
  <span class="text-loading-dot6"></span> 
  <span class="text-loading-dot6"></span> 
</span> 
<span id="transactionhistorymessageinsidethedropbox" style="display: none;">Transaction history</span>
</p>
</div><!--flex div-->
</div><!-- USER SIDE TRANSACTION HISTORY DROP MESSAGE-->
<!---->

<!---->
<!--TRANSACTIONS ISSUE OPTION MESSAGE ON USER'S SIDE box drop-->
<div id="transactionissuemessagedropboxtouserside" style="display: none;">
<div class="messagedropboxtousersideflexdiv">
<p class="messagedeliveredcheckmark-boxmessage"><i class="fa-solid fa-check-double messagedeliveredcheckmark" ></i></p>
<p class="messagedropboxtouserside-boxmessage-p">
<span class="chat-text-loading" id="chattextloading7"> 
  <span class="text-loading-dot7"></span> 
  <span class="text-loading-dot7"></span> 
  <span class="text-loading-dot7"></span> 
</span> 
<span id="transactionissuemessageinsidethedropbox" style="display: none;">Transaction issue</span>
</p>
</div><!--flex div-->
</div><!-- USER SIDE TRANSACTION ISSUE DROP MESSAGE-->
<!---->

<!---->
<!--ACCOUNT LIMITS OPTION MESSAGE ON USER'S SIDE box drop-->
<div id="accountlimitsmessagedropboxtouserside" style="display: none;">
<div class="messagedropboxtousersideflexdiv">
<p class="messagedeliveredcheckmark-boxmessage"><i class="fa-solid fa-check-double messagedeliveredcheckmark" ></i></p>
<p class="messagedropboxtouserside-boxmessage-p">
<span class="chat-text-loading" id="chattextloading8"> 
  <span class="text-loading-dot8"></span> 
  <span class="text-loading-dot8"></span> 
  <span class="text-loading-dot8"></span> 
</span> 
<span id="accountlimitsmessageinsidethedropbox" style="display: none;">Account limits</span>
</p>
</div><!--flex div-->
</div><!-- USER SIDE ACCOUNT LIMIT DROP MESSAGE-->
<!---->

<!---->
<!--TAX ACCOUNT OPTION MESSAGE ON USER'S SIDE box drop-->
<div id="mytaxmessagedropboxtouserside" style="display: none;">
<div class="messagedropboxtousersideflexdiv">
<p class="messagedeliveredcheckmark-boxmessage"><i class="fa-solid fa-check-double messagedeliveredcheckmark" ></i></p>
<p class="messagedropboxtouserside-boxmessage-p">
<span class="chat-text-loading" id="chattextloading9"> 
  <span class="text-loading-dot8"></span> 
  <span class="text-loading-dot8"></span> 
  <span class="text-loading-dot8"></span> 
</span> 
<span id="mytaxmessageinsidethedropbox" style="display: none;">my Tax account</span>
</p>
</div><!--flex div-->
</div><!-- USER SIDE TTAX ACCOUNT DROP MESSAGE-->
<!---->
</div><!--USER SIDE MESSAGE-->
<!---->

<!--BOT RESPONSES TO USER OPTION SELECTED-->
<div id="botresponsetouseroptionselecteddiv">
<!---->
<!--REFUND RESPONSE-->
<div id="botresponsetorefundoptionselected">
<!--BOT RESPONSE BOX1-->
<div id="botresponsemessageboxandprofilediv1" class="messageboxandprofiledivblock" style="display: none;">
<!--message1-->
<div class="messageboxandprofilediv">
  <p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<p class="customersupporttextresponsebox-p" id="botresponsecustomersupporttextresponsebox1"> 
  <span class="chat-text-loading" id="botresponsechattextloading1"> 
      <span class="botresponse-text-loading-dot1"></span> 
      <span class="botresponse-text-loading-dot1"></span> 
      <span class="botresponse-text-loading-dot1"></span> 
  </span>  
<span id="botresponsecustomersupportmessageresponsetoyesitsme1" style="display: none;">Hi <span id="membernameinbotrefundmessageresponse1">member</span>, I've received your request and understand you're seeking a refund.</span>
</p><!---->
</div><!--message1-flex-->
<!--message2-->
<div class="customersupportresponsetorefundissue" id="customersupportresponsetorefundissue2" style="display: none;">
<div class="messageboxandprofilediv">
<p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<p class="customersupporttextresponsebox-p" id="customersupportresponsetorefundissuemessagebox2"> 
<span class="chat-text-loading" id="botresponsechattextloading2"> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
</span> 
<span id="customersupportresponsetorefundissuemessageboxspan2" style="display: none;"><span style="display: block;">To process your transaction refund, simply follow these easy steps: click the link below to activate refund button.</span><button class="linkbuttons" onclick="redirectToActivateRefundButtonFromCustomerService()">portal.customer-support.activaterefundbutton/helpdesk
</button></span>
</p>
</div><!--message2-flex-->
</div><!--message2-block-->
<!--message3-->
<div class="customersupportresponsetorefundissue" id="customersupportresponsetorefundissue3" style="display: none;">
<div class="messageboxandprofilediv">
<p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<p class="customersupporttextresponsebox-p" id="customersupportresponsetorefundissuemessagebox3"> 
  <span class="chat-text-loading" id="botresponsechattextloading3"> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
</span> 
<span id="customersupportresponsetorefundissuemessageboxspan3" style="display: none;"><span style="display: block; margin: 5px 0px; width: 180px;">- Click on the "Activate Refund Button" link above.</span><span style="display: block">- Navigate to Withdrawals History
</span><span style="display: block; margin: 5px 0px;">- Check and review your transactions to identify the one you want to refund.
</span><span style="display: block; margin: 5px 0px;">- Select the specific transaction you wish to refund.
</span><span style="display: block; margin: 5px 0px;">- Enter the reason for requesting a refund.
</span><span style="display: block; margin: 5px 0px;">- Review refund details and confirm your request.</span>
</span>
</p>
</div><!--message3-flex-->
</div><!--message3-block-->
<!--select an option and direct chat message4-->
<div class="customersupportresponsetorefundissue" id="customersupportresponsetorefundissueselectanoption1" style="display: none;">
<div class="messageboxandprofilediv" >
<p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<div class="customersupporttextresponsebox-p" id="customersupportresponsetorefundissuemessageboxselectanoption1"> 
<div id="customersupportresponsetorefundissuemessageboxspanselectanoption1" style="display: none;"><div style="display: block; margin: 5px 5px;"><p class="selectanoptionincustomerserviceselectanoptionbuttons-p"><button class="selectanoptionafterbotmessageresponse displayselectanoptionaferbotresponseformale" id="selectanoptionafterbotmessageresponsebutton"onclick="onclickSelectanOptionAfterBotResponseForMale()" style="display: none;">Select an Option</button> <button class="selectanoptionafterbotmessageresponse displayselectanoptionaferbotresponseforfemale" id="selectanoptionafterbotmessageresponsefemalebutton"onclick="onclickSelectanOptionAfterBotResponseForFemale()" style="display: none;">Select an Option</button> <button class="selectanoptionafterbotmessageresponse"  id="directchatafterbotmessageresponsebutton"onclick="directChat()">Direct chat</button></p></div>
</div>
</div><!--response-->
</div><!--message4-flex-->
</div><!--select an option message4-block-->
</div><!--MESSAGES BOX-->
</div><!--REFUND RESPONSE-->
<!---->

<!---->
<!--DEPOSIT RESPONSE-->
<div id="botresponsetodepositoptionselected">
<!--BOT RESPONSE BOX1-->
<div id="botresponsemessageboxandprofilediv2" class="messageboxandprofiledivblock" style="display: none;">
<!--message1-->
<div class="messageboxandprofilediv">
  <p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<p class="customersupporttextresponsebox-p" id="botresponsecustomersupporttextresponsebox"> 
  <span class="chat-text-loading" id="botresponsechattextloading4"> 
      <span class="botresponse-text-loading-dot1"></span> 
      <span class="botresponse-text-loading-dot1"></span> 
      <span class="botresponse-text-loading-dot1"></span> 
  </span>  
<span id="botresponsecustomersupportmessageresponsetoyesitsme2" style="display: none;">Hi <span id="membernameinbotdepositmessageresponse1">member</span>, thanks for reaching out. I'd be happy to assist you with your deposit request.</span>
</p><!---->
</div><!--message1-flex-->
<!--message2-->
<div class="customersupportresponsetorefundissue" id="customersupportresponsetodepositissue2" style="display: none;">
<div class="messageboxandprofilediv">
<p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<p class="customersupporttextresponsebox-p" id="customersupportresponsetodepositissuemessagebox2"> 
<span class="chat-text-loading" id="botresponsechattextloading5"> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
</span> 
<span id="customersupportresponsetodepositissuemessageboxspan2" style="display: none;"><span style="display: block;">I've checked on our end, and our deposit system is functioning normally. To proceed with your deposit, please click the link below to access your deposit portal and check your transaction status. You'll receive updates on the progress.
</span><button class="linkbuttons" onclick="redirectToMakeDepositDashboardPortal()">deposit/dashboard/portal/.customer-support.portal/helpdesk
</button></span>
</p>
</div><!--message2-flex-->
</div><!--message2-block-->
<!--message3-->
<div class="customersupportresponsetorefundissue" id="customersupportresponsetodepositissue3" style="display: none;">
<div class="messageboxandprofilediv">
<p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<p class="customersupporttextresponsebox-p" id="customersupportresponsetodepositissuemessagebox3"> 
  <span class="chat-text-loading" id="botresponsechattextloading6"> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
</span> 
<span id="customersupportresponsetodepositissuemessageboxspan3" style="display: none;">I'll keep you updated on the status of your deposit. Is there anything else I can assist you with today <span id="membernameinbotdepositmessageresponse2"></span>?
</span>
</p>
</div><!--message3-flex-->
</div><!--message3-block-->
<!--select an option and direct chat message4-->
<div class="customersupportresponsetorefundissue" id="customersupportresponsetorefundissueselectanoption2" style="display: none;">
<div class="messageboxandprofilediv" >
<p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<div class="customersupporttextresponsebox-p" id="customersupportresponsetorefundissuemessageboxselectanoption2"> 
<div id="customersupportresponsetorefundissuemessageboxspanselectanoption2" style="display: none;"><div style="display: block; margin: 5px 5px;"><p class="selectanoptionincustomerserviceselectanoptionbuttons-p"><button class="selectanoptionafterbotmessageresponse displayselectanoptionaferbotresponseformale" id="selectanoptionafterbotmessageresponsebutton"onclick="onclickSelectanOptionAfterBotResponseForMale()" style="display: none;">Select an Option</button> <button class="selectanoptionafterbotmessageresponse displayselectanoptionaferbotresponseforfemale" id="selectanoptionafterbotmessageresponsefemalebutton"onclick="onclickSelectanOptionAfterBotResponseForFemale()" style="display: none;">Select an Option</button> <button class="selectanoptionafterbotmessageresponse"  id="directchatafterbotmessageresponsebutton"onclick="directChat()">Direct chat</button></p></div>
</div>
</div><!--response-->
</div><!--message4-flex-->
</div><!--select an option message4-block-->
</div><!--MESSAGES BOX-->
</div><!--DEPOSIT RESPONSE-->
<!---->

<!---->
<!--WITHDRAWAL RESPONSE-->
<div id="botresponsetowithdrawalsoptionselected">
<!--BOT RESPONSE BOX1-->
<div id="botresponsemessageboxandprofilediv3" class="messageboxandprofiledivblock" style="display: none;">
<!--message1-->
<div class="messageboxandprofilediv">
  <p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<p class="customersupporttextresponsebox-p" id="botresponsecustomersupporttextresponsebox"> 
  <span class="chat-text-loading" id="botresponsechattextloading7"> 
      <span class="botresponse-text-loading-dot1"></span> 
      <span class="botresponse-text-loading-dot1"></span> 
      <span class="botresponse-text-loading-dot1"></span> 
  </span>  
<span id="botresponsecustomersupportmessageresponsetoyesitsme3" style="display: none;">I understand you're experiencing some issues with withdrawals. I'm here to provide a clear explanation and solution to help you resolve the issue you're facing and get your withdrawals processed and approved to recipient account as quickly and smoothly as possible.
</span>
</p><!---->
</div><!--message1-flex-->
<!--message2-->
<div class="customersupportresponsetorefundissue" id="customersupportresponsetowithdrawalsissue2" style="display: none;">
<div class="messageboxandprofilediv">
<p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<p class="customersupporttextresponsebox-p" id="customersupportresponsetowithdrawalsissuemessagebox2"> 
<span class="chat-text-loading" id="botresponsechattextloading8"> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
</span> 
<span id="customersupportresponsetowithdrawalsissuemessageboxspan2" style="display: none;">
<!--deposit message-->
<span class="makedeposittoclearwithdrawalsissuemessage">
  <span style="display: block; margin: 10px 0px;  font-weight: bold; width: 180px;"> Issue Identification:</span>
  <span style="display: block">
    We've identified the issue causing the delay in your withdrawals: your account status is currently inactive.  
  </span>
  <span style="display: block; margin: 10px 0px; font-weight: bold; width: 180px;">Step 1: Activate Your Account
  </span>
  <span style="display: block">
    To activate your account, you need to make a first deposit into your account. This step is crucial as it signifies a real fund transaction. How do you activate your account? 
  </span>
  <span style="display: block; margin: 10px 0px; font-weight: bold; width: 180px;">Step 2: Make a Deposit
  </span>
  <span style="display: block">
    Please make a deposit into your account as soon as possible. This will not only activate your account but also ensure that any delays in withdrawals are removed immediately.  
  </span>
  <span style="display: block; margin: 10px 0px; font-weight: bold; width: 180px;"> Explanation:
  </span>
  <span style="display: block">
    When your account is inactive, it's like putting a hold on your financial transactions. By making a deposit, you're essentially "waking up" your account and allowing us to process your withdrawals smoothly. Think of it as a safety mechanism to prevent any unauthorized transactions.  
  </span>
  <span style="display: block; margin: 10px 0px;  font-weight: bold; width: 180px;">Benefits of Activating Your Account:
  </span>
  <span style="display: block; margin-left: 5px;">
    - Immediate removal of withdrawal delays  
  </span>
  <span style="display: block; margin-left: 5px;">
    - Seamless processing of transactions 
  </span>
  <span style="display: block; margin-left: 5px;">
    - Enhanced account security 
  </span>
  <span style="display: block; margin: 10px 0px; font-weight: bold; width: 180px;">Call to Action:
  </span>
  <span style="display: block">
    Please make a deposit now to activate your account and get your withdrawals processed quickly and efficiently.
  </span>
</span><!--deposit messge-->
<!--pay tax-->
<span class="paytaxtoclearwithdrawalsissuemessage" style="display: none;">
  <span style="display: block; margin: 5px 0px; margin-bottom: 10px; font-weight: bold; width: 180px;">Issue Explanation:
  </span>
  <span style="display: block">
    We've identified the reason for the delay in activating your account, despite your recent deposit: outstanding tax payments. Please note that your account will remain inactive, and withdrawals will not be approved until your tax obligations are met. 
  </span>
  <span style="display: block; margin: 5px 0px; margin-bottom: 10px; font-weight: bold; width: 180px;">Step 1: Review Your Tax Obligations
  </span>
  <span style="display: block">
    Please check your tax account to determine the amount owed.
  </span>
  <span style="display: block; margin: 5px 0px; margin-bottom: 10px; font-weight: bold; width: 180px;">Step 2: Pay Off Your Tax Debt
  </span>
  <span style="display: block">
    Settle your outstanding tax payments as soon as possible. This will help us resolve the issue and activate your account. 
  </span>
  <span style="display: block; margin: 5px 0px; margin-bottom: 10px; font-weight: bold; width: 180px;"> Step 3: Government Approval
  </span>
  <span style="display: block">
  Once your tax payments are cleared, the government will approve your withdrawals, and we'll be able to process them promptly.
  </span>
  <span style="display: block; margin: 5px 0px; margin-bottom: 10px; font-weight: bold; width: 180px;">Benefits of Resolving the Tax Issue:
  </span>
  <span style="display: block; margin-left: 5px;">
    - Immediate activation of your account  
  </span>
  <span style="display: block; margin-left: 5px;">
    - Approval of withdrawals by the government 
  </span>
  <span style="display: block; margin-left: 5px;">
    - Seamless processing of transactions 
  </span>
  <span style="display: block; margin: 5px 0px; margin-bottom: 10px; font-weight: bold; width: 180px;">Call to Action:
  </span>
  <span style="display: block">
    Please settle your tax obligations now to resolve the issue and get your account activated. If you have any questions or concerns, feel free to reach out. We're here to help!
  </span>
</span><!--pay tax messge-->
</span>
</p>
</div><!--message2-flex-->
</div><!--message2-block-->
<!--message3-->
<div class="customersupportresponsetorefundissue" id="customersupportresponsetowithdrawalsissue3" style="display: none;">
<div class="messageboxandprofilediv">
<p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<p class="customersupporttextresponsebox-p" id="customersupportresponsetowithdrawalsissuemessagebox3"> 
  <span class="chat-text-loading" id="botresponsechattextloading9"> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
</span> 
<span id="customersupportresponsetowithdrawalsissuemessageboxspan3" style="display: none;">
<!--deposit message-->
<span class="makedeposittoclearwithdrawalsissuemessage"><span style="display: block;">Note: Please confirm once you've made a deposit, and we'll promptly expedite the activation of your account and processing of your withdrawals. You can check the status of your deposit by clicking on the link below.
</span><button class="linkbuttons" onclick="redirectToMakeDepositDashboardPortal()">deposit/dashboard/portal/.customer-support.portal/helpdesk
</button>
</span>
</span><!--deposit message-->
<!--tax message-->
<span class="paytaxtoclearwithdrawalsissuemessage" style="display: none;"><span style="display: block;">Note: Please confirm once you've paid off your tax debt, and we'll expedite the activation of your account and processing of your withdrawals. Click on the link below to check your tax account status.
</span><button class="linkbuttons" onclick="redirectToTaxDashboardPortal()">mytaxaccount/dashboard/customer-support.portal/tax
</button>
</span>
</span><!--tax message-->
</p>
</div><!--message3-flex-->
</div><!--message3-block-->

<!--message4-->
<div class="customersupportresponsetorefundissue" id="customersupportresponsetowithdrawalsissue4" style="display: none;">
<div class="messageboxandprofilediv">
<p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<p class="customersupporttextresponsebox-p" id="customersupportresponsetowithdrawalsissuemessagebox4"> 
  <span class="chat-text-loading" id="botresponsechattextloading10"> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
</span> 
<span id="customersupportresponsetowithdrawalsissuemessageboxspan4" style="display: none;">Please let me know if you have any questions or concerns about the deposit issues. I'm here to help and provide clarity on any doubts you may have. Your prompt attention to this matter is greatly appreciated, and I look forward to resolving this together.
</span>
</p>
</div><!--message4-flex-->
</div><!--message4-block-->

<!--select an option and direct chat message5-->
<div class="customersupportresponsetorefundissue" id="customersupportresponsetorefundissueselectanoption3" style="display: none;">
<div class="messageboxandprofilediv" >
<p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<div class="customersupporttextresponsebox-p" id="customersupportresponsetorefundissuemessageboxselectanoption3"> 
<div id="customersupportresponsetorefundissuemessageboxspanselectanoption3" style="display: none;"><div style="display: block; margin: 5px 5px;"><p class="selectanoptionincustomerserviceselectanoptionbuttons-p"><button class="selectanoptionafterbotmessageresponse displayselectanoptionaferbotresponseformale" id="selectanoptionafterbotmessageresponsebutton"onclick="onclickSelectanOptionAfterBotResponseForMale()" style="display: none;">Select an Option</button> <button class="selectanoptionafterbotmessageresponse displayselectanoptionaferbotresponseforfemale" id="selectanoptionafterbotmessageresponsefemalebutton"onclick="onclickSelectanOptionAfterBotResponseForFemale()" style="display: none;">Select an Option</button> <button class="selectanoptionafterbotmessageresponse"  id="directchatafterbotmessageresponsebutton"onclick="directChat()">Direct chat</button></p></div>
</div>
</div><!--response-->
</div><!--select an onption-flex-->
</div><!--select an option message5-block-->
</div><!--MESSAGES BOX-->
</div><!--WITHDRAWAL RESPONSE-->
<!---->

<!---->
<!--TRANSACTION HISTORY RESPONSE-->
<div id="botresponsetotransactionhistoryoptionselected">
<!--BOT RESPONSE BOX1-->
<div id="botresponsemessageboxandprofilediv4" class="messageboxandprofiledivblock" style="display: none;">
<!--message1-->
<div class="messageboxandprofilediv">
  <p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<p class="customersupporttextresponsebox-p" id="botresponsecustomersupporttextresponsebox"> 
  <span class="chat-text-loading" id="botresponsechattextloading11"> 
      <span class="botresponse-text-loading-dot1"></span> 
      <span class="botresponse-text-loading-dot1"></span> 
      <span class="botresponse-text-loading-dot1"></span> 
  </span>  
<span id="botresponsecustomersupportmessageresponsetoyesitsme4" style="display: none;">I understand that you're encountering some difficulties regarding your transaction history. I'll provide a brief clarification to assist you.</span>
</p><!---->
</div><!--message1-flex-->
<!--message2-->
<div class="customersupportresponsetorefundissue" id="customersupportresponsetotransactionhistoryissue2" style="display: none;">
<div class="messageboxandprofilediv">
<p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<p class="customersupporttextresponsebox-p" id="customersupportresponsetotransactionhistoryissuemessagebox2"> 
<span class="chat-text-loading" id="botresponsechattextloading12"> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
</span> 
<span id="customersupportresponsetotransactionhistoryissuemessageboxspan2" style="display: none;">
  <span style="display: block; margin: 10px 0px;  font-weight: bold; width: 180px;">Transaction History Issue Explanation
  </span>
  <span style="display: block">
    We want to clarify how our system handles transaction history records. Please note that we will not delete transaction history records from our end. However, you may choose to delete them from your end, but please exercise caution:
  </span>
  <span style="display: block; margin: 10px 0px; font-weight: bold; width: 180px;">Recipient Confirmation
  </span>
  <span style="display: block">
    Before deleting any transaction history records, ensure that the recipient has confirmed receipt of the funds. 
  </span>
  <span style="display: block; margin: 10px 0px; font-weight: bold; width: 180px;">Avoid Deleting Unconfirmed Transactions
  </span>
  <span style="display: block">
    Do not delete transaction history records if the recipient has not confirmed receipt or has not received the funds. Deleting unconfirmed transactions may result in loss of funds.  
  </span>
  <span style="display: block; margin: 10px 0px; font-weight: bold; width: 180px;"> Important Note
  </span>
  <span style="display: block">
    Once you delete transaction history records from your end, they cannot be retrieved or reversed by our system. Therefore, please only delete records when you are certain that the transaction is complete and confirmed.  
  </span>
  <span style="display: block; margin: 10px 0px;  font-weight: bold; width: 180px;">Precaution
  </span>
  <span style="display: block">
    To avoid any issues, please double-check that the recipient has confirmed receipt of the funds before deleting any transaction history records.  
  </span>
</span>
</p>
</div><!--message2-flex-->
</div><!--message2-block-->
<!--message3-->
<div class="customersupportresponsetorefundissue" id="customersupportresponsetotransactionhistoryissue3" style="display: none;">
<div class="messageboxandprofilediv">
<p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<p class="customersupporttextresponsebox-p" id="customersupportresponsetotransactionhistoryissuemessagebox3"> 
  <span class="chat-text-loading" id="botresponsechattextloading13"> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
</span> 
<span id="customersupportresponsetotransactionhistoryissuemessageboxspan3" style="display: none;">
  <span style="display: block; margin: 10px 0px; font-weight: bold; width: 180px;">Summary
  </span>
  <span style="display: block">
    We will not delete transaction history records from our end. You may delete them from your end, but only after confirming that the recipient has received the funds. Be cautious, as deleting unconfirmed transactions may result in loss of funds. The purpose of keeping transaction history records is to maintain a record of funds transferred, allowing you to request a refund and receive a refund if the transaction was not received by the recipient. By keeping these records, you can ensure that you have a paper trail to facilitate refunds and protect your funds.
  </span>
</span>
</p>
</div><!--message3-flex-->
</div><!--message3-block-->

<!--select an option and direct chat message5-->
<div class="customersupportresponsetorefundissue" id="customersupportresponsetorefundissueselectanoption5" style="display: none;">
<div class="messageboxandprofilediv" >
<p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<div class="customersupporttextresponsebox-p" id="customersupportresponsetorefundissuemessageboxselectanoption5"> 
<div id="customersupportresponsetorefundissuemessageboxspanselectanoption5" style="display: none;"><div style="display: block; margin: 5px 5px;"><p class="selectanoptionincustomerserviceselectanoptionbuttons-p"><button class="selectanoptionafterbotmessageresponse displayselectanoptionaferbotresponseformale" id="selectanoptionafterbotmessageresponsebutton"onclick="onclickSelectanOptionAfterBotResponseForMale()" style="display: none;">Select an Option</button> <button class="selectanoptionafterbotmessageresponse displayselectanoptionaferbotresponseforfemale" id="selectanoptionafterbotmessageresponsefemalebutton"onclick="onclickSelectanOptionAfterBotResponseForFemale()" style="display: none;">Select an Option</button> <button class="selectanoptionafterbotmessageresponse"  id="directchatafterbotmessageresponsebutton"onclick="directChat()">Direct chat</button></p></div>
</div>
</div><!--response-->
</div><!--select an onption-flex-->
</div><!--select an option message5-block-->
</div><!--MESSAGES BOX-->
</div><!--TRANSACTION HISTORY RESPONSE-->
<!---->

<!---->
<!--TRANSACTION ISSUE RESPONSE-->
<div id="botresponsetotransactionissueoptionselected">
<!--BOT RESPONSE BOX1-->
<div id="botresponsemessageboxandprofilediv5" class="messageboxandprofiledivblock" style="display: none;">
<!--message1-->
<div class="messageboxandprofilediv">
  <p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<p class="customersupporttextresponsebox-p" id="botresponsecustomersupporttextresponsebox"> 
  <span class="chat-text-loading" id="botresponsechattextloading14"> 
      <span class="botresponse-text-loading-dot1"></span> 
      <span class="botresponse-text-loading-dot1"></span> 
      <span class="botresponse-text-loading-dot1"></span> 
  </span>  
<span id="botresponsecustomersupportmessageresponsetoyesitsme5" style="display: none;">Having trouble with withdrawal transaction from your account to a recipient's account? I am here to provide you with the necessary clarification and guidance to resolve this issue.</span>
</p><!---->
</div><!--message1-flex-->
<!--message2-->
<div class="customersupportresponsetorefundissue" id="customersupportresponsetotransactionissue2" style="display: none;">
<div class="messageboxandprofilediv">
<p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<p class="customersupporttextresponsebox-p" id="customersupportresponsetotransactionissuemessagebox2"> 
<span class="chat-text-loading" id="botresponsechattextloading15"> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
</span> 
<span id="customersupportresponsetotransactionissuemessageboxspan2" style="display: none;">
  <span style="display: block; margin: 10px 0px;  font-weight: bold; width: 180px;">Identify the Issue
  </span>
  <span style="display: block">
    The transaction issue you're experiencing is due to a full transaction history record, which is preventing you from making new withdrawal transactions.
  </span>
  <span style="display: block; margin: 10px 0px; font-weight: bold; width: 180px;">Solution
  </span>
  <span style="display: block">
    To resolve this issue, you'll need to delete some transaction history records to free up space. This will allow you to make new withdrawal transactions. 
  </span>
  <span style="display: block; margin: 10px 0px; font-weight: bold; width: 180px;">Important Precaution
  </span>
  <span style="display: block">
    Before deleting any transaction history records, please review the rules for deleting transaction records. This is crucial to ensure that you're deleting the correct records and avoiding any potential issues. 
  </span>
  <span style="display: block; margin: 10px 0px; font-weight: bold; width: 180px;"> Delete Transaction History Record
  </span>
  <span style="display: block">
    Once you've reviewed the rules, delete a transaction history record to free up space. This will allow you to make new withdrawal transactions.  
  </span>
  <span style="display: block; margin: 10px 0px;  font-weight: bold; width: 180px;">Verify
  </span>
  <span style="display: block">
    After deleting a transaction history record, verify that you can now make new withdrawal transactions. 
  </span>
</span>
</p>
</div><!--message2-flex-->
</div><!--message2-block-->
<!--message3-->
<div class="customersupportresponsetorefundissue" id="customersupportresponsetotransactionissue3" style="display: none;">
<div class="messageboxandprofilediv">
<p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<p class="customersupporttextresponsebox-p" id="customersupportresponsetotransactionissuemessagebox3"> 
  <span class="chat-text-loading" id="botresponsechattextloading16"> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
</span> 
<span id="customersupportresponsetotransactionissuemessageboxspan3" style="display: none;">By following these steps, you'll be able to resolve the transaction issue and make new withdrawal transactions. Remember to always review the rules before deleting, understand the limitation, and take the necessary steps to resolve the issue.
</span>
</p>
</div><!--message3-flex-->
</div><!--message3-block-->

<!--select an option and direct chat message5-->
<div class="customersupportresponsetorefundissue" id="customersupportresponsetorefundissueselectanoption6" style="display: none;">
<div class="messageboxandprofilediv" >
<p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<div class="customersupporttextresponsebox-p" id="customersupportresponsetorefundissuemessageboxselectanoption6"> 
<div id="customersupportresponsetorefundissuemessageboxspanselectanoption6" style="display: none;"><div style="display: block; margin: 5px 5px;"><p class="selectanoptionincustomerserviceselectanoptionbuttons-p"><button class="selectanoptionafterbotmessageresponse displayselectanoptionaferbotresponseformale" id="selectanoptionafterbotmessageresponsebutton"onclick="onclickSelectanOptionAfterBotResponseForMale()" style="display: none;">Select an Option</button> <button class="selectanoptionafterbotmessageresponse displayselectanoptionaferbotresponseforfemale" id="selectanoptionafterbotmessageresponsefemalebutton"onclick="onclickSelectanOptionAfterBotResponseForFemale()" style="display: none;">Select an Option</button> <button class="selectanoptionafterbotmessageresponse"  id="directchatafterbotmessageresponsebutton"onclick="directChat()">Direct chat</button></p></div>
</div>
</div><!--response-->
</div><!--select an onption-flex-->
</div><!--select an option message5-block-->
</div><!--MESSAGES BOX-->
</div><!--TRANSACTION HISTORY RESPONSE-->
<!---->

<!---->
<!--ACCOUNT LIMITS RESPONSE-->
<div id="botresponsetoaccountlimitsoptionselected">
<!--BOT RESPONSE BOX1-->
<div id="botresponsemessageboxandprofilediv6" class="messageboxandprofiledivblock" style="display: none;">
<!--message1-->
<div class="messageboxandprofilediv">
  <p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<p class="customersupporttextresponsebox-p" id="botresponsecustomersupporttextresponsebox"> 
  <span class="chat-text-loading" id="botresponsechattextloading17"> 
      <span class="botresponse-text-loading-dot1"></span> 
      <span class="botresponse-text-loading-dot1"></span> 
      <span class="botresponse-text-loading-dot1"></span> 
  </span>  
<span id="botresponsecustomersupportmessageresponsetoyesitsme6" style="display: none;">Review your account limits status to confirm your current transaction capacity and avoid any potential restrictions.</span>
</p><!---->
</div><!--message1-flex-->
<!--message2-->
<div class="customersupportresponsetorefundissue" id="customersupportresponsetoaccountlimits2" style="display: none;">
<div class="messageboxandprofilediv">
<p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<p class="customersupporttextresponsebox-p" id="customersupportresponsetoaccountlimitsmessagebox2"> 
<span class="chat-text-loading" id="botresponsechattextloading18"> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
</span> 
<span id="customersupportresponsetoaccountlimitsmessageboxspan2" style="display: none;">
  <span style="display: block; margin: 10px 0px;  font-weight: bold; width: 180px;">Transaction limits
  </span>
  <span style="display: block">
    You have a total limit of 15 transactions. Once this limit is reached, no further transactions can be made until the limit is reset.
  </span>
  <span style="display: block; margin: 10px 0px; font-weight: bold; width: 180px;">Balance limits
  </span>
  <span style="display: block">
    No minimum or maximum balance requirements apply. Your account can hold an unlimited balance amount. 
  </span>
  <span style="display: block; margin: 10px 0px; font-weight: bold; width: 180px;">Withdrawal limits
  </span>
  <span style="display: block">
    Your withdrawal limit is based on your account balance status. You can withdraw up to the available balance in your account. 
  </span>
  <span style="display: block; margin: 10px 0px; font-weight: bold; width: 180px;"> Deposit limits
  </span>
  <span style="display: block">
    No limits apply to deposit amounts. You can deposit unlimited funds into your account. 
  </span>
  <span style="display: block; margin: 10px 0px; font-weight: bold; width: 180px;"> Transfer limits
  </span>
  <span style="display: block">
    You can make unlimited transfers between your accounts, with no restrictions on transfer amounts or frequency. 
  </span>
</span>
</p>
</div><!--message2-flex-->
</div><!--message2-block-->
<!--message3-->
<div class="customersupportresponsetorefundissue" id="customersupportresponsetoaccountlimits3" style="display: none;">
<div class="messageboxandprofilediv">
<p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<p class="customersupporttextresponsebox-p" id="customersupportresponsetoaccountlimitsmessagebox3"> 
  <span class="chat-text-loading" id="botresponsechattextloading19"> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
</span> 
<span id="customersupportresponsetoaccountlimitsmessageboxspan3" style="display: none;">These limits and settings are in place to help you manage your account effectively and prevent any potential issues. If you have any questions or need further assistance, please don't hesitate to ask!
</span>
</p>
</div><!--message3-flex-->
</div><!--message3-block-->

<!--select an option and direct chat message5-->
<div class="customersupportresponsetorefundissue" id="customersupportresponsetorefundissueselectanoption7" style="display: none;">
<div class="messageboxandprofilediv" >
<p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<div class="customersupporttextresponsebox-p" id="customersupportresponsetorefundissuemessageboxselectanoption7"> 
<div id="customersupportresponsetorefundissuemessageboxspanselectanoption7" style="display: none;"><div style="display: block; margin: 5px 5px;"><p class="selectanoptionincustomerserviceselectanoptionbuttons-p"><button class="selectanoptionafterbotmessageresponse displayselectanoptionaferbotresponseformale" id="selectanoptionafterbotmessageresponsebutton"onclick="onclickSelectanOptionAfterBotResponseForMale()" style="display: none;">Select an Option</button> <button class="selectanoptionafterbotmessageresponse displayselectanoptionaferbotresponseforfemale" id="selectanoptionafterbotmessageresponsefemalebutton"onclick="onclickSelectanOptionAfterBotResponseForFemale()" style="display: none;">Select an Option</button> <button class="selectanoptionafterbotmessageresponse"  id="directchatafterbotmessageresponsebutton"onclick="directChat()">Direct chat</button></p></div>
</div>
</div><!--response-->
</div><!--select an onption-flex-->
</div><!--select an option message5-block-->
</div><!--MESSAGES BOX-->
</div><!--ACCOUNT LIMITS RESPONSE-->
<!---->

<!---->
<!--MY TAX RESPONSE-->
<div id="botresponsetodepositoptionselected">
<!--BOT RESPONSE BOX1-->
<div id="botresponsemessageboxandprofilediv7" class="messageboxandprofiledivblock" style="display: none;">
<!--message1-->
<div class="messageboxandprofilediv">
  <p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<p class="customersupporttextresponsebox-p" id="botresponsecustomersupporttextresponsebox"> 
  <span class="chat-text-loading" id="botresponsechattextloading20"> 
      <span class="botresponse-text-loading-dot1"></span> 
      <span class="botresponse-text-loading-dot1"></span> 
      <span class="botresponse-text-loading-dot1"></span> 
  </span>  
<span id="botresponsecustomersupportmessageresponsetoyesitsme7" style="display: none;">Ensure that you prioritize your tax obligations to avoid any potential complications. I will guide you through the process and provide you with a comprehensive understanding of your tax status and the relevant information you need to be aware of.</span>
</p><!---->
</div><!--message1-flex-->
<!--message2-->
<div class="customersupportresponsetorefundissue" id="customersupportresponsetomytax2" style="display: none;">
<div class="messageboxandprofilediv">
<p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<p class="customersupporttextresponsebox-p" id="customersupportresponsetomytaxmessagebox2"> 
<span class="chat-text-loading" id="botresponsechattextloading21"> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
</span> 
<span id="customersupportresponsetomytaxmessageboxspan2" style="display: none;">
  <span style="display: block">
    Here's a breakdown of how your tax cut and share are assigned to you for federal tax purposes:
  </span>
  <span style="display: block; margin: 10px 0px;  font-weight: bold; width: 180px;">Federal taxes
  </span>
  <span style="display: block">
    The federal government withholds 25% of lottery winnings for federal taxes, as outlined in the Tax Code. However, in this instance, the IRS has managed to withhold only 15% of your awarded funds, which is a reduced percentage.
  </span>
  <span style="display: block; margin: 10px 0px; font-weight: bold; width: 180px;">Awarded funds
  </span>
  <span style="display: block">
    To calculate your awarded funds, 15% has been deducted from the total amount, leaving you with the remaining balance after the 15% tax has been withheld by the IRS for federal taxes. 
  </span>
  <span style="display: block; margin: 10px 0px; font-weight: bold; width: 180px;"> Tax charges
  </span>
  <span style="display: block">
    Finally, the only tax left to be paid is the state tax demand, which is a mere 0.5% of your funded balance. This is the final tax payment required, and it ensures that you receive the remaining balance of your awarded funds, after all tax deductions have been made.  
  </span>
  <span style="display: block; margin: 10px 0px; font-weight: bold; width: 180px;">Tax implications
  </span>
  <span style="display: block">
    Regarding tax implications, the federal government takes steps to avoid pushing you into a higher tax bracket, which could lead to additional tax liabilities. To achieve this, the federal government grant organization balances and settles the state government's tax charges, which amount to 2.9% of your funded balance. 
  </span>
</span>
</p>
</div><!--message2-flex-->
</div><!--message2-block-->
<!--message3-->
<div class="customersupportresponsetorefundissue" id="customersupportresponsetomytax3" style="display: none;">
<div class="messageboxandprofilediv">
<p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<p class="customersupporttextresponsebox-p" id="customersupportresponsetomytaxmessagebox3"> 
  <span class="chat-text-loading" id="botresponsechattextloading22"> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
    <span class="botresponse-text-loading-dot1"></span> 
</span> 
<span id="customersupportresponsetomytaxmessageboxspan3" style="display: none;">
  However, various tax deductions and credits, such as the charitable contribution deduction, may be available to offset the tax liability, potentially reducing the amount of taxes owed. In your specific situation, only 15% of your awarded funds were withheld for taxes, which is a lower percentage than the standard 25% federal tax withholding. Furthermore, after applying these tax deductions and credits, you now only have a remaining 0.5% of your funded balance left to clear, which is a significantly reduced amount compared to the initial tax liability.
<span style="display: block;">Click on the link below to check your tax status
  </span><button class="linkbuttons" onclick="redirectToTaxDashboardPortal()">mytaxaccount/dashboard/customer-support.portal/tax
  </button>
</span>
</p>
</div><!--message3-flex-->
</div><!--message3-block-->
<!--select an option and direct chat message4-->
<div class="customersupportresponsetorefundissue" id="customersupportresponsetorefundissueselectanoption8" style="display: none;">
<div class="messageboxandprofilediv" >
<p class="customersupportprofilepictureinchatconversation"><img id="customersupportprofileimagematchinchatconversation" class="customersupportprofilepictureinchat" src=""></p>
<div class="customersupporttextresponsebox-p" id="customersupportresponsetorefundissuemessageboxselectanoption8"> 
<div id="customersupportresponsetorefundissuemessageboxspanselectanoption8" style="display: none;"><div style="display: block; margin: 5px 5px;"><p class="selectanoptionincustomerserviceselectanoptionbuttons-p"><button class="selectanoptionafterbotmessageresponse displayselectanoptionaferbotresponseformale" id="selectanoptionafterbotmessageresponsebutton"onclick="onclickSelectanOptionAfterBotResponseForMale()" style="display: none;">Select an Option</button> <button class="selectanoptionafterbotmessageresponse displayselectanoptionaferbotresponseforfemale" id="selectanoptionafterbotmessageresponsefemalebutton"onclick="onclickSelectanOptionAfterBotResponseForFemale()" style="display: none;">Select an Option</button> <button class="selectanoptionafterbotmessageresponse"  id="directchatafterbotmessageresponsebutton"onclick="directChat()">Direct chat</button></p></div>
</div>
</div><!--response-->
</div><!--message4-flex-->
</div><!--select an option message4-block-->
</div><!--MESSAGES BOX-->
</div><!--MY TAX RESPONSE-->
<!---->
</div><!--BOT RESPONSES-->
<!---->

<!--SEND A MESSAGE-->
<div id="completeandfillsendamessagechatboxheighttomaxheightdiv" style="display: none;">
<p class="youhaveselectedanoptioninchatboxheight">send keywords</p>
</div>
<!--DIRECT CHAT CONVERSATIONS DIV-->
<div id="dropchatconversationshere" style="display: none;"></div>
<!--DIRECT CHATS DIV-->

</div><!--chat message div-->
<span class="directchatloading-dot" style="display: none;"></span>
<div id="chatmessagebottomidlocationfounder" style="margin: 10px 0px"></div>
</div><!--CHAT MESSAGE SECTION-->
<!--CHAT CONVERSATION-->
<!--textarea-->
<div id="memberandcustomersupportchatboxtextareadiv"  class="memberandcustomersupportchatboxtextareadiv">
<div class="memberandcustomersupportchatboxtextareaflexdiv">
<p class="memberandcustomersupporttextareachat-p"><textarea placeholder="write a message..." id="memberandcustomersupporttextareachat"></textarea></p>
<p class="chatboxtextareasendmessagebutton-p"><button id="sendmessagebutton" onclick="sendMessage()"><i class="fa-solid fa-paper-plane"></i></i></button></p>
</div><!--flex-->
</div><!--textareadisplay-->

</div><!--padding-->
</div><!--CHAT BOX-->

</div><!--CUSTOMER SUPPORT DIV-->
</div><!--BREACH DIV-->
<script>
function displayPopupNotificationUpdateInCustomerService(){
  document.getElementById('youhaveturnonnoitificationupdatescustomerservice').style.display = 'block';
  document.getElementById('membershipupdatenotificationincustomerservice').style.display = 'none';
  document.getElementById('plusbuttonincustomerservicebellnotification').innerHTML = '<i class="fa-solid fa-check" style="color: green;"></i>';
  setTimeout(function(){
    document.getElementById('youhaveturnonnoitificationupdatescustomerservice').style.display = 'none';
  document.getElementById('membershipupdatenotificationincustomerservice').style.display = 'none';
  },5000);
}
function displayPopupMembershipUpdateInCustomerService(){
  document.getElementById('youhaveturnonnoitificationupdatescustomerservice').style.display = 'none';
  document.getElementById('membershipupdatenotificationincustomerservice').style.display = 'block';
  setTimeout(function(){
  document.getElementById('youhaveturnonnoitificationupdatescustomerservice').style.display = 'none';
  document.getElementById('membershipupdatenotificationincustomerservice').style.display = 'none';
  },5000)
}
let newFPntsTodayinCs = Math.floor(Math.random() * (33 - 6)) + 6;
function incrementnewFPntsTodayinCs() {
  if (newFPntsTodayinCs >= 6) { // lower limit
    document.getElementById('newfundedparticipantsupdatetodayincustomerservice').innerText = newFPntsTodayinCs.toLocaleString(); // format as string with commas
    newFPntsTodayinCs = Math.floor(Math.random() * (33 - 6)) + 6; // generate a random number between 6 and 33
    setTimeout(incrementnewFPntsTodayinCs, 100000); // decrement every 5 seconds
  }
}
incrementnewFPntsTodayinCs();
//fg bio message
const customerServiceBioMessageInCustomerService = [
"Security reminder: protect your funds by enabling two-factor authentication and monitoring your account activity regularly.",
"Security alert: beware of suspicious emails and never click on unfamiliar links or download attachments.",
"Protect your account: use a strong and unique password, and avoid using public computers or public Wi-Fi to access your account.",
"Two-factor authentication: add an extra layer of security to your account by enabling 2FA and receiving verification codes via SMS or authenticator app.",
"Monitor your activity: regularly review your account transactions and report any unusual or unauthorized activity to our support team.",
"Phishing warning: be cautious of fake emails or messages that ask for your login credentials or personal information.",
"Update your software: keep your operating system, browser, and other software up to date to ensure you have the latest security patches and features.",
"Backup your data: regularly backup your important files and data to a secure location, such as an external hard drive or cloud storage service.",
"Secure your device: use a lock screen password or biometric authentication to prevent unauthorized access to your device.",
"Be vigilant: stay informed about the latest security threats and scams, and be cautious when using public computers or public Wi-Fi."
];
let currentcustomerServiceBioMessageInCustomerServiceIndex = 0;
function displaycustomerServiceBioMessageInCustomerService() {
  const randomIndex = Math.floor(Math.random() * customerServiceBioMessageInCustomerService.length);
  document.getElementById("fggrantbiomessageincustomerservice").innerText = customerServiceBioMessageInCustomerService[randomIndex];
  currentcustomerServiceBioMessageInCustomerServiceIndex = randomIndex;
  setTimeout(displaycustomerServiceBioMessageInCustomerService, 10000);
}
displaycustomerServiceBioMessageInCustomerService();
function youCantViewMembersItIsPrivate(){
  const youCantView = document.getElementById('sorrywekeepourmembersprivateincs');
  if (youCantView.style.display === 'none'){
    youCantView.style.display = 'block';
  } else {
    youCantView.style.display = 'none';
  }
}
function isThisYouConfirmCheckInCustomerService(){
 document.getElementById('switchprofilesbetweencustomersupportandfggrant').style.display = 'none';
 const element = document.getElementById('isthisyouinconfirmingincustomerchatbox-div');
 if (element.style.display === 'none'){
  element.style.display = 'block';
 } else {
  element.style.display = 'none';
 }
}
let currentImage = "female";
function swapCustomerSupportGender(){
  const image = document.getElementById('customersupportprofile-img');
  if (currentImage === "female") {
    image.src = "gif/customer service male profile.jpg";
    currentImage = "male";
    document.getElementById('okgotitcustomersupportgenderswap').style.display = 'block';
    document.getElementById('nonevermindcustomersupportgenderswap').style.display = 'none';
    document.getElementById('chatwithmalesupportspan').style.display = 'none';
    document.getElementById('chatwithfemalesupportspan').style.display = 'block';
    //customer support profile switching
    document.getElementById('switchprofilesbetweencustomersupportandfggrant').style.display = 'none';
     // apply male profile to male support in chat
     const images = document.querySelectorAll('img.customersupportprofilepictureinchat');
     // Loop through each img element and update the src attribute
     images.forEach((img) => {
     img.src = "gif/customer service male profile.jpg";
     });
     // set "is this you button" display to male
     document.getElementById('yesitsmedetailsconfirmwithfemalesupportbutton').style.display = 'none';
     document.getElementById('yesitsmedetailsconfirmwithmalesupportbutton').style.display = 'block';

     //SELECT AN OPTION BUTTON FOR FEMALE
    const femaleElements = document.querySelectorAll('.displayselectanoptionaferbotresponseforfemale');
    femaleElements.forEach((femaleElements) => {
      femaleElements.style.display = 'none';
    });
    const maleElements = document.querySelectorAll('.displayselectanoptionaferbotresponseformale');
    maleElements.forEach((maleElements) => {
      maleElements.style.display = 'block';
    });
  } else {
    image.src = "gif/customer service female profile.jpg";
    currentImage = "female";
    document.getElementById('okgotitcustomersupportgenderswap').style.display = 'block';
    document.getElementById('nonevermindcustomersupportgenderswap').style.display = 'none';
    document.getElementById('chatwithmalesupportspan').style.display = 'block';
    document.getElementById('chatwithfemalesupportspan').style.display = 'none';
    //customer support profile switching
    document.getElementById('switchprofilesbetweencustomersupportandfggrant').style.display = 'none';
    
     // apply female profile to female support
     const images = document.querySelectorAll('img.customersupportprofilepictureinchat');
     // Loop through each img element and update the src attribute
     images.forEach((img) => {
     img.src = "gif/customer service female profile.jpg";
     });
     // set "is this you button" display to female
     document.getElementById('yesitsmedetailsconfirmwithfemalesupportbutton').style.display = 'block';
     document.getElementById('yesitsmedetailsconfirmwithmalesupportbutton').style.display = 'none';

     //SELECT AN OPTION BUTTON FOR FEMALE
    const femaleElements = document.querySelectorAll('.displayselectanoptionaferbotresponseforfemale');
    femaleElements.forEach((femaleElements) => {
      femaleElements.style.display = 'none';
    });
    const maleElements = document.querySelectorAll('.displayselectanoptionaferbotresponseformale');
    maleElements.forEach((maleElements) => {
      maleElements.style.display = 'block';
    });
  }
  //disable text area
  var textarea = document.getElementById('memberandcustomersupporttextareachat');
  textarea.disabled = true;
  textarea.placeholder = "select an option";
  //disable send message button
  document.getElementById('sendmessagebutton').disabled = true;
  document.getElementById('sendmessagebutton').style.color = 'rgb(206, 206, 206)';
}
let currentImage2 = "female2";
function swapCustomerSupportGender2Male(){
const image2 = document.getElementById('customersupportprofile-img');
image2.src = "gif/customer service male profile.jpg";
currentImage2 = "male2";

//set male profile picture to male support in chat
 const images = document.querySelectorAll('img.customersupportprofilepictureinchat');
// Loop through each img element and update the src attribute
images.forEach((img) => {
  img.src = "gif/customer service male profile.jpg";
});

  //disable text area
  var textarea = document.getElementById('memberandcustomersupporttextareachat');
  textarea.disabled = true;
  textarea.placeholder = "select an option";
  //disable send message button
  document.getElementById('sendmessagebutton').disabled = true;
  document.getElementById('sendmessagebutton').style.color = 'rgb(206, 206, 206)';

// set "is this you button" display to male
document.getElementById('yesitsmedetailsconfirmwithfemalesupportbutton').style.display = 'none';
document.getElementById('yesitsmedetailsconfirmwithmalesupportbutton').style.display = 'block';

document.getElementById('okgotitcustomersupportgenderswap').style.display = 'block';
document.getElementById('nonevermindcustomersupportgenderswap').style.display = 'none';
document.getElementById('chatwithmalesupportspan').style.display = 'none';
document.getElementById('chatwithfemalesupportspan').style.display = 'block';
const element = document.getElementById('switchprofilesbetweencustomersupportandfggrant');
element.style.transform = 'scale(1)';
    element.style.transition = 'transform 0.5s ease-in-out';
    element.style.transform = 'scale(0)';
    setTimeout(() => {
      element.style.display = 'none';
      document.getElementById('switchprofilebetweenmalecsandfggrant-div').style.display = 'block';
      document.getElementById('switchprofilebetweenfemalecsandfggrant-div').style.display = 'none';
      document.getElementById('activenowstatusupdateformalesupport').style.display = 'none';
      document.getElementById('activenowstatusupdateformalesupport').style.display = 'block';
      document.getElementById('customersupportprofileactivedotspan').style.display = 'block';
    }, 500);
//SELECT AN OPTION BUTTON FOR FEMALE
const femaleElements = document.querySelectorAll('.displayselectanoptionaferbotresponseforfemale');
    femaleElements.forEach((femaleElements) => {
      femaleElements.style.display = 'none';
    });
    const maleElements = document.querySelectorAll('.displayselectanoptionaferbotresponseformale');
    maleElements.forEach((maleElements) => {
      maleElements.style.display = 'block';
    });
}
function swapCustomerSupportGender2Female(){
const image2 = document.getElementById('customersupportprofile-img');
image2.src = "gif/customer service female profile.jpg";
currentImage2 = "female2";

//set female profile picture to female customer support in chats
const images = document.querySelectorAll('img.customersupportprofilepictureinchat');
images.forEach((img) => {
  img.src = "gif/customer service female profile.jpg";
});

  //disable text area
  var textarea = document.getElementById('memberandcustomersupporttextareachat');
  textarea.disabled = true;
  textarea.placeholder = "select an option";
  //disable send message button
  document.getElementById('sendmessagebutton').disabled = true;
  document.getElementById('sendmessagebutton').style.color = 'rgb(206, 206, 206)';

// set "is this you button" display to female
document.getElementById('yesitsmedetailsconfirmwithfemalesupportbutton').style.display = 'block';
document.getElementById('yesitsmedetailsconfirmwithmalesupportbutton').style.display = 'none';


document.getElementById('okgotitcustomersupportgenderswap').style.display = 'block';
document.getElementById('nonevermindcustomersupportgenderswap').style.display = 'none';
document.getElementById('chatwithmalesupportspan').style.display = 'block';
document.getElementById('chatwithfemalesupportspan').style.display = 'none';
const element = document.getElementById('switchprofilesbetweencustomersupportandfggrant');
element.style.transform = 'scale(1)';
    element.style.transition = 'transform 0.5s ease-in-out';
    element.style.transform = 'scale(0)';
    setTimeout(() => {
      element.style.display = 'none';
      document.getElementById('switchprofilebetweenmalecsandfggrant-div').style.display = 'none';
      document.getElementById('switchprofilebetweenfemalecsandfggrant-div').style.display = 'block';
      document.getElementById('activenowstatusupdateforfemalesupport').style.display = 'block';
      document.getElementById('activenowstatusupdateformalesupport').style.display = 'none';
      document.getElementById('customersupportprofileactivedotspan').style.display = 'block';
    }, 500);
//SELECT AN OPTION BUTTON FOR FEMALE
    const femaleElements = document.querySelectorAll('.displayselectanoptionaferbotresponseforfemale');
    femaleElements.forEach((femaleElements) => {
      femaleElements.style.display = 'block';
    });
    const maleElements = document.querySelectorAll('.displayselectanoptionaferbotresponseformale');
    maleElements.forEach((maleElements) => {
      maleElements.style.display = 'none';
    });
}

function noNevermindswapCustomerSupportGender(){
  document.getElementById('swapcustomersupportgenderdisplay').style.display = 'none';
  document.getElementById('nonevermindcustomersupportgenderswap').style.display = 'none';
  document.getElementById('okgotitcustomersupportgenderswap').style.display = 'none';
  document.getElementById('customersupportprofileactivedotspan').style.display = 'block';
  //SELECT AN OPTION BUTTON FOR FEMALE
  const femaleElements = document.querySelectorAll('.displayselectanoptionaferbotresponseforfemale');
    femaleElements.forEach((femaleElements) => {
      femaleElements.style.display = 'block';
    });
    const maleElements = document.querySelectorAll('.displayselectanoptionaferbotresponseformale');
    maleElements.forEach((maleElements) => {
      maleElements.style.display = 'none';
    });
}
function switchCustomerSupportProfilesAndFg(){
  document.getElementById('isthisyouinconfirmingincustomerchatbox-div').style.display = 'none';
  document.getElementById('fggrantstatspincustomersupportdivfixed').style.display = 'none';
  const element = document.getElementById('switchprofilesbetweencustomersupportandfggrant');
  if (element.style.display === 'none'){
    element.style.transform = 'scale(0)';
    element.style.transition = 'transform 0.5s ease-in-out';
    setTimeout(() => {
      element.style.display = 'block';
    }, 50);
    setTimeout(() => {
      element.style.transform = 'scale(1)';
    }, 100);
  } else {
    element.style.transform = 'scale(1)';
    element.style.transition = 'transform 0.5s ease-in-out';
    element.style.transform = 'scale(0)';
    setTimeout(() => {
      element.style.display = 'none';
    }, 500);
  }
}
function viewFGProfileinPortraitCustomerSupport(){
document.getElementById('isthisyouinconfirmingincustomerchatbox-div').style.display = 'none';
document.getElementById('switchprofilesbetweencustomersupportandfggrant').style.display = 'none';
 document.getElementById('fggrantstatspincustomersupportdivfixed').style.display = 'block';
 document.getElementById('fggrantstatspincustomersupportdivfixed').style.position = 'fixed';
 document.getElementById('fggrantstatspincustomersupportdivfixed').style.maxHeight = '80vh';
 document.getElementById('fggrantstatspincustomersupportdivfixed').style.overflowY = 'auto';
 document.getElementById('switchprofilesbetweencustomersupportandfggrant').style.display = 'none';
 document.getElementById('customersupportprofileactivedot').style.display = 'none';
 document.getElementById('exitcustomerservicebuttonsdiv').style.display = 'none';
 //send message button 
 document.getElementById('sendmessagebutton').style.display = 'none';
}
function exitFGProfileViewinPortraitCustomerSupport(){
 document.getElementById('fggrantstatspincustomersupportdivfixed').style.display = 'none';
 document.getElementById('customersupportprofileactivedot').style.display = 'block';
 document.getElementById('exitcustomerservicebuttonsdiv').style.display = 'block';
 //send message button 
 document.getElementById('sendmessagebutton').style.display = 'block';
}
</script>
</div>
</div><!--CUSTOMER SERVICE-->  
</body>
</html>