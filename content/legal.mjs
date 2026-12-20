/* FAQ, Privacy Policy and Refund Policy. EN, DE and KO side by side.
   Korean (ko) added.
   Booking, payment and refund facts come from the Terms and Conditions (content/site.json, reservations_terms):
   when the terms change, change them here too. The privacy text describes what this website really does
   (mail-app forms, localStorage, Google Fonts / Maps, Frankfurter rates): update it when a form service,
   analytics or a payment provider is added. */
const MAIL = '<a href="mailto:Info@mongoleitour.com">Info@mongoleitour.com</a>';

export const FAQ = {
  title: { en: 'Frequently Asked Questions', de: 'Häufig gestellte Fragen', ko: '자주 묻는 질문' },
  groups: [
    { en: 'Booking and payment', de: 'Buchung und Zahlung', ko: '예약 및 결제', items: [
      { en: ['How do I book a tour?', `<p>Choose a tour, pick your dates and number of travellers, and send us the request. It is only a request, no payment is due at that point. We reply by email. You can also write to ${MAIL} or on <a href="https://wa.me/97689848514">WhatsApp</a>.</p>`],
        de: ['Wie buche ich eine Reise?', `<p>Wählen Sie eine Reise, Ihre Reisedaten und die Anzahl der Reisenden und senden Sie uns die Anfrage. Es ist nur eine Anfrage, eine Zahlung ist zu diesem Zeitpunkt nicht fällig. Wir antworten per E-Mail. Sie können auch an ${MAIL} oder per <a href="https://wa.me/97689848514">WhatsApp</a> schreiben.</p>`],
        ko: ['투어는 어떻게 예약하나요?', `<p>원하시는 투어와 날짜, 여행 인원을 선택하신 후 문의를 보내 주십시오. 이는 예약 문의일 뿐이며 이 단계에서는 결제하실 필요가 없습니다. 답변은 이메일로 드립니다. ${MAIL} 또는 <a href="https://wa.me/97689848514">WhatsApp</a>으로도 문의하실 수 있습니다.</p>`] },
      { en: ['When do I have to pay?', '<p>A deposit of 50% of the tour price confirms your reservation. The balance is due 21 days before departure.</p>'],
        de: ['Wann muss ich bezahlen?', '<p>Mit einer Anzahlung von 50 % des Reisepreises wird Ihre Reservierung bestätigt. Der Restbetrag ist 21 Tage vor Reisebeginn fällig.</p>'],
        ko: ['결제는 언제 해야 하나요?', '<p>투어 요금의 50%를 예약금으로 납부하시면 예약이 확정됩니다. 잔금은 출발 21일 전까지 납부하셔야 합니다.</p>'] },
      { en: ['In which currency are the prices?', '<p>Our prices are in euro. The currency menu at the top of the page converts them with daily reference rates, so amounts in other currencies are a guide only.</p>'],
        de: ['In welcher Währung sind die Preise angegeben?', '<p>Unsere Preise sind in Euro. Das Währungsmenü oben auf der Seite rechnet sie mit täglichen Referenzkursen um, Beträge in anderen Währungen dienen daher nur zur Orientierung.</p>'],
        ko: ['요금은 어떤 통화로 표시되나요?', '<p>모든 요금은 유로로 표시됩니다. 페이지 상단의 통화 메뉴는 매일 고시되는 기준 환율로 금액을 환산해 보여 드리므로, 다른 통화로 표시된 금액은 참고용입니다.</p>'] },
      { en: ['I am travelling alone. What does that mean for the price?', '<p>Prices are based on two people sharing a room or ger. If you travel alone, we assign you a roommate of the same gender, or you can have a room to yourself and pay the single supplement.</p>'],
        de: ['Ich reise allein. Was bedeutet das für den Preis?', '<p>Die Preise gelten bei zwei Personen pro Zimmer oder Jurte. Wenn Sie allein reisen, weisen wir Ihnen eine Zimmerpartnerin oder einen Zimmerpartner desselben Geschlechts zu, oder Sie wohnen gegen Einzelzimmerzuschlag allein.</p>'],
        ko: ['혼자 여행하는데, 요금은 어떻게 되나요?', '<p>요금은 2인이 객실 또는 게르 하나를 함께 사용하는 기준입니다. 혼자 여행하시는 경우 같은 성별의 룸메이트를 배정해 드리며, 싱글 차지를 내시고 객실을 혼자 사용하실 수도 있습니다.</p>'] }
    ] },
    { en: 'Changes and cancellation', de: 'Änderungen und Stornierung', ko: '변경 및 취소', items: [
      { en: ['Can I change my tour after booking?', '<p>Yes, send us your request in writing. We do our best to make it possible but cannot guarantee it, and a change can cost extra. Any extra cost is payable within 7 days of our notice and no later than 14 days before the service.</p>'],
        de: ['Kann ich meine Reise nach der Buchung ändern?', '<p>Ja, bitte senden Sie uns Ihren Wunsch schriftlich. Wir bemühen uns, ihn zu erfüllen, können es aber nicht garantieren, und eine Änderung kann zusätzlich kosten. Zusatzkosten sind innerhalb von 7 Tagen nach unserer Mitteilung und spätestens 14 Tage vor der Leistung zu zahlen.</p>'],
        ko: ['예약 후에 투어를 변경할 수 있나요?', '<p>네, 변경 요청을 서면으로 보내 주십시오. 가능하도록 최선을 다하겠지만 보장해 드릴 수는 없으며, 변경 시 추가 비용이 발생할 수 있습니다. 추가 비용은 저희의 안내를 받으신 날로부터 7일 이내, 늦어도 해당 서비스 14일 전까지 납부하셔야 합니다.</p>'] },
      { en: ['What happens if I have to cancel?', '<p>Please tell us in writing. The cancellation charge depends on the services you booked. We can also help you move to another trip in the same calendar year. See our <a href="/refund/">Refund Policy</a>.</p>'],
        de: ['Was passiert, wenn ich stornieren muss?', '<p>Bitte teilen Sie uns das schriftlich mit. Die Stornogebühr hängt von den gebuchten Leistungen ab. Gern helfen wir Ihnen auch, auf eine andere Reise im selben Kalenderjahr umzubuchen. Siehe <a href="/refund/">Rückerstattung</a>.</p>'],
        ko: ['예약을 취소해야 하면 어떻게 되나요?', '<p>서면으로 알려 주십시오. 취소 수수료는 예약하신 서비스에 따라 다릅니다. 같은 해 안의 다른 여행으로 변경하실 수 있도록 도와드릴 수도 있습니다. 자세한 내용은 <a href="/refund/">환불 정책</a>을 참고해 주십시오.</p>'] },
      { en: ['What if you cancel the tour?', '<p>We refund all payments we have received from you.</p>'],
        de: ['Was ist, wenn Sie die Reise absagen?', '<p>Wir erstatten alle Zahlungen, die wir von Ihnen erhalten haben.</p>'],
        ko: ['여행사에서 투어를 취소하면 어떻게 되나요?', '<p>고객님께 받은 모든 금액을 환불해 드립니다.</p>'] }
    ] },
    { en: 'Travelling in Mongolia', de: 'Unterwegs in der Mongolei', ko: '몽골 여행 정보', items: [
      { en: ['When is the best time to travel?', '<p>Summer, from June to August, often brings 25–35 °C by day, with cooler nights and short showers. Autumn is considered one of the best times, with clear skies and pleasant temperatures. Winter is long, dry and extremely cold, with temperatures below −30 °C. More on the <a href="/blog/information-about-the-weather/">weather in Mongolia</a>.</p>'],
        de: ['Wann ist die beste Reisezeit?', '<p>Im Sommer, von Juni bis August, sind es tagsüber oft 25–35 °C, bei kühleren Nächten und kurzen Schauern. Der Herbst gilt mit klarem Himmel und angenehmen Temperaturen als eine der besten Reisezeiten. Der Winter ist lang, trocken und extrem kalt, mit Temperaturen unter −30 °C. Mehr zum <a href="/blog/information-about-the-weather/">Wetter in der Mongolei</a>.</p>'],
        ko: ['여행하기 가장 좋은 시기는 언제인가요?', '<p>6월부터 8월까지의 여름에는 낮 기온이 25–35 °C까지 오르는 날이 많고, 밤에는 선선하며 짧은 소나기가 내리기도 합니다. 가을은 맑은 하늘과 쾌적한 기온으로 여행하기 가장 좋은 시기 중 하나로 꼽힙니다. 겨울은 길고 건조하며 −30 °C 아래로 떨어질 만큼 매우 춥습니다. <a href="/blog/information-about-the-weather/">몽골의 날씨</a>에 대해 더 알아보십시오.</p>'] },
      { en: ['What should I pack?', '<p>Both warm and light clothing, whatever the season: days and nights differ a lot and the weather can change suddenly. You are responsible for bringing suitable clothing and equipment, so ask us if you are unsure what your tour needs.</p>'],
        de: ['Was soll ich einpacken?', '<p>Zu jeder Jahreszeit warme und leichte Kleidung: Tag und Nacht unterscheiden sich stark, und das Wetter kann plötzlich umschlagen. Für geeignete Kleidung und Ausrüstung sind Sie selbst verantwortlich. Fragen Sie uns, wenn Sie unsicher sind, was Ihre Reise erfordert.</p>'],
        ko: ['무엇을 챙겨 가야 하나요?', '<p>계절과 관계없이 따뜻한 옷과 가벼운 옷을 모두 챙기십시오. 낮과 밤의 기온 차가 크고 날씨가 갑자기 바뀔 수 있습니다. 알맞은 의류와 장비는 고객님께서 직접 준비하셔야 하므로, 투어에 무엇이 필요한지 잘 모르시겠다면 저희에게 문의해 주십시오.</p>'] },
      { en: ['Where will I sleep?', '<p>Depending on the tour: in ger camps, hotels, guest houses, tents or with a nomadic family. See <a href="/stay/">where you will stay</a>.</p>'],
        de: ['Wo werde ich übernachten?', '<p>Je nach Reise in Jurtencamps, Hotels, Gästehäusern, Zelten oder bei einer Nomadenfamilie. Siehe <a href="/stay/">Unterkünfte</a>.</p>'],
        ko: ['숙박은 어디에서 하나요?', '<p>투어에 따라 게르 캠프, 호텔, 게스트하우스, 텐트 또는 유목민 가정에서 묵습니다. <a href="/stay/">숙소 안내</a>를 참고해 주십시오.</p>'] },
      { en: ['What are the currency and time zone?', '<p>The currency is the Mongolian tugrik (MNT). Most of the country is 8 hours ahead of GMT; the western provinces of Khovd, Uvs and Bayan-Ulgii are 7 hours ahead.</p>'],
        de: ['Welche Währung und Zeitzone gelten?', '<p>Die Währung ist der mongolische Tugrik (MNT). Der größte Teil des Landes liegt 8 Stunden vor GMT, die westlichen Provinzen Khovd, Uvs und Bajan-Ulgii 7 Stunden.</p>'],
        ko: ['통화와 시간대는 어떻게 되나요?', '<p>통화는 몽골 투그릭(MNT)입니다. 국토 대부분은 GMT보다 8시간 빠르며, 서부의 홉드, 옵스, 바양울기 아이막은 7시간 빠릅니다.</p>'] }
    ] }
  ]
};

export const PRIVACY = {
  title: { en: 'Privacy Policy', de: 'Datenschutzerklärung', ko: '개인정보 처리방침' },
  en: `<p>This page explains which personal data we receive when you use this website or contact us, and what we do with it. Last updated: December 2026.</p>
<h2>Who is responsible</h2>
<p>Mongolei Tour, Sukhbaatar District, 8th Khoroo, 11th Khoroolol, Munkhbul Office 19-305, 211213 Ulaanbaatar, Mongolia. Email: ${MAIL}</p>
<h2>What you send us</h2>
<p>The booking, contact and newsletter forms do not store anything on this website. They open your own email app with a prepared message, and we receive your data only when you send that email. Depending on the form it contains:</p>
<ul><li>your name, email address and phone number</li><li>the tour, travel dates and number of travellers</li><li>your message</li><li>for the newsletter, your email address and country or region</li></ul>
<p>If you write to us on WhatsApp or another messenger, that provider’s own privacy policy applies as well.</p>
<h2>What we use it for</h2>
<p>We use your data to answer you, to plan and carry out your tour, and to send the newsletter if you asked for it. We pass on to hotels, camps, carriers and local partners only what they need to provide your services. We do not sell your data.</p>
<h2>What is saved in your browser</h2>
<p>This website saves your language, your currency and the exchange rates of the day in your browser’s local storage, so that your choice is kept. You can delete them at any time in your browser settings. We do not use advertising or analytics cookies.</p>
<h2>Services from other providers</h2>
<p>When a page loads, your browser connects to the services below and sends them your IP address:</p>
<ul><li>our hosting provider, which delivers the website</li><li>Google Fonts, for the typefaces</li><li>Google Maps, for the map on the contact page; Google may set its own cookies there</li><li>Frankfurter (frankfurter.dev), for the exchange rates</li></ul>
<h2>How long we keep it</h2>
<p>We keep your data for as long as we need it for your request or tour, and for as long as the law requires. You can unsubscribe from the newsletter at any time by email.</p>
<h2>Your rights</h2>
<p>You can ask us which data we hold about you, and have it corrected or deleted. Write to ${MAIL}. If you live in the European Union, you can also complain to your data protection authority.</p>`,
  de: `<p>Diese Seite erklärt, welche personenbezogenen Daten wir erhalten, wenn Sie diese Website nutzen oder uns kontaktieren, und was wir damit tun. Stand: Dezember 2026.</p>
<h2>Verantwortlich</h2>
<p>Mongolei Tour, Sukhbaatar Bezirk, 8. Khoroo, 11. Khoroolol, Munkhbul Office 19-305, 211213 Ulaanbaatar, Mongolei. E-Mail: ${MAIL}</p>
<h2>Was Sie uns senden</h2>
<p>Die Formulare für Buchung, Kontakt und Newsletter speichern nichts auf dieser Website. Sie öffnen Ihr eigenes E-Mail-Programm mit einer vorbereiteten Nachricht, und wir erhalten Ihre Daten erst, wenn Sie diese E-Mail absenden. Je nach Formular enthält sie:</p>
<ul><li>Ihren Namen, Ihre E-Mail-Adresse und Telefonnummer</li><li>die Reise, die Reisedaten und die Anzahl der Reisenden</li><li>Ihre Nachricht</li><li>beim Newsletter Ihre E-Mail-Adresse und Ihr Land oder Ihre Region</li></ul>
<p>Wenn Sie uns über WhatsApp oder einen anderen Messenger schreiben, gilt zusätzlich die Datenschutzerklärung dieses Anbieters.</p>
<h2>Wofür wir die Daten verwenden</h2>
<p>Wir verwenden Ihre Daten, um Ihnen zu antworten, Ihre Reise zu planen und durchzuführen und, falls gewünscht, den Newsletter zu senden. An Hotels, Camps, Transportunternehmen und lokale Partner geben wir nur weiter, was sie für Ihre Leistungen benötigen. Wir verkaufen Ihre Daten nicht.</p>
<h2>Was in Ihrem Browser gespeichert wird</h2>
<p>Diese Website speichert Ihre Sprache, Ihre Währung und die Wechselkurse des Tages im lokalen Speicher Ihres Browsers, damit Ihre Auswahl erhalten bleibt. Sie können sie jederzeit in den Browsereinstellungen löschen. Wir verwenden keine Werbe- oder Analyse-Cookies.</p>
<h2>Dienste anderer Anbieter</h2>
<p>Beim Laden einer Seite verbindet sich Ihr Browser mit den folgenden Diensten und übermittelt ihnen Ihre IP-Adresse:</p>
<ul><li>unserem Hosting-Anbieter, der die Website ausliefert</li><li>Google Fonts für die Schriftarten</li><li>Google Maps für die Karte auf der Kontaktseite; Google kann dort eigene Cookies setzen</li><li>Frankfurter (frankfurter.dev) für die Wechselkurse</li></ul>
<h2>Wie lange wir Daten aufbewahren</h2>
<p>Wir bewahren Ihre Daten so lange auf, wie wir sie für Ihre Anfrage oder Reise benötigen und wie das Gesetz es verlangt. Den Newsletter können Sie jederzeit per E-Mail abbestellen.</p>
<h2>Ihre Rechte</h2>
<p>Sie können erfahren, welche Daten wir über Sie gespeichert haben, und sie berichtigen oder löschen lassen. Schreiben Sie an ${MAIL}. Wenn Sie in der Europäischen Union leben, können Sie sich auch bei Ihrer Datenschutzbehörde beschweren.</p>`,
  ko: `<p>이 페이지에서는 고객님께서 본 웹사이트를 이용하시거나 저희에게 연락하실 때 저희가 받는 개인정보와 그 이용 방법을 설명합니다. 최종 업데이트: 2026년 12월.</p>
<h2>개인정보 책임자</h2>
<p>Mongolei Tour, 몽골 울란바토르 211213, 수흐바타르 구 제8호로, 제11호롤롤, 뭉흐볼 오피스 19-305. 이메일: ${MAIL}</p>
<h2>고객님께서 보내 주시는 정보</h2>
<p>예약, 문의 및 뉴스레터 양식은 본 웹사이트에 어떠한 정보도 저장하지 않습니다. 이 양식들은 미리 작성된 메시지와 함께 고객님의 이메일 앱을 열어 주며, 고객님께서 그 이메일을 보내셔야만 저희가 정보를 받게 됩니다. 양식에 따라 다음 내용이 포함됩니다.</p>
<ul><li>성명, 이메일 주소 및 전화번호</li><li>투어, 여행 날짜 및 여행 인원</li><li>고객님의 메시지</li><li>뉴스레터의 경우 이메일 주소와 국가 또는 지역</li></ul>
<p>WhatsApp 또는 다른 메신저로 연락하시는 경우, 해당 서비스 제공자의 개인정보 처리방침도 함께 적용됩니다.</p>
<h2>정보의 이용 목적</h2>
<p>저희는 고객님께 답변을 드리고, 투어를 계획하고 진행하며, 신청하신 경우 뉴스레터를 보내 드리기 위해 고객님의 정보를 이용합니다. 호텔, 캠프, 운송업체 및 현지 협력업체에는 서비스 제공에 꼭 필요한 정보만 전달합니다. 고객님의 정보를 판매하지 않습니다.</p>
<h2>브라우저에 저장되는 정보</h2>
<p>본 웹사이트는 고객님의 선택을 유지하기 위해 언어, 통화 및 당일 환율을 브라우저의 로컬 스토리지에 저장합니다. 이 정보는 브라우저 설정에서 언제든지 삭제하실 수 있습니다. 저희는 광고용 또는 분석용 쿠키를 사용하지 않습니다.</p>
<h2>다른 제공자의 서비스</h2>
<p>페이지가 열릴 때 고객님의 브라우저는 아래 서비스에 연결되며, 이들에게 고객님의 IP 주소가 전송됩니다.</p>
<ul><li>웹사이트를 제공하는 저희 호스팅 업체</li><li>글꼴을 위한 Google Fonts</li><li>문의 페이지 지도를 위한 Google Maps(Google이 자체 쿠키를 설정할 수 있습니다)</li><li>환율 정보를 위한 Frankfurter(frankfurter.dev)</li></ul>
<h2>보관 기간</h2>
<p>저희는 고객님의 문의 또는 투어에 필요한 기간 동안, 그리고 법률이 요구하는 기간 동안 정보를 보관합니다. 뉴스레터는 언제든지 이메일로 수신을 거부하실 수 있습니다.</p>
<h2>고객님의 권리</h2>
<p>고객님께서는 저희가 보유한 본인의 정보를 확인하시고, 이를 정정하거나 삭제하도록 요청하실 수 있습니다. ${MAIL}로 연락해 주십시오. 유럽연합에 거주하시는 경우 해당 국가의 개인정보 보호 감독기관에 민원을 제기하실 수도 있습니다.</p>`
};

export const REFUND = {
  title: { en: 'Refund Policy', de: 'Rückerstattung', ko: '환불 정책' },
  en: `<p>This page sums up what our <a href="/terms/">Terms and Conditions</a> say about cancellations and refunds. If the two ever differ, the Terms and Conditions apply.</p>
<h2>Deposit and balance</h2>
<p>A deposit of 50% of the package price is required to confirm a reservation. The balance is due 21 days before departure. If it is not paid on time, we may regard the reservation as cancelled.</p>
<h2>If you cancel</h2>
<p>Please tell us in writing. Cancellation charges vary with the type of service you booked, so ask us which charges apply to your booking. We are also happy to help you transfer to another trip in the same calendar year.</p>
<h2>If we cancel</h2>
<p>We refund all payments received. This constitutes full settlement.</p>
<h2>Changes and unused services</h2>
<p>Refunds for services that are removed from a package or not used cannot be guaranteed. We decide case by case.</p>
<h2>Late arrival or no-show</h2>
<p>If you do not arrive on time or do not check in at a hotel, a no-show charge applies. It varies with the type of service.</p>
<h2>How to ask for a refund</h2>
<p>Write to ${MAIL} with your name, the tour and your travel dates.</p>`,
  de: `<p>Diese Seite fasst zusammen, was unsere <a href="/terms/">Allgemeinen Geschäftsbedingungen</a> zu Stornierungen und Rückerstattungen regeln. Bei Abweichungen gelten die Allgemeinen Geschäftsbedingungen.</p>
<h2>Anzahlung und Restbetrag</h2>
<p>Zur Bestätigung einer Reservierung ist eine Anzahlung von 50 % des Reisepreises erforderlich. Der Restbetrag ist 21 Tage vor Reisebeginn fällig. Wird er nicht fristgerecht bezahlt, können wir die Reservierung als storniert betrachten.</p>
<h2>Wenn Sie stornieren</h2>
<p>Bitte teilen Sie uns das schriftlich mit. Die Stornogebühren variieren je nach Art der gebuchten Leistung. Fragen Sie uns, welche Gebühren für Ihre Buchung gelten. Gern helfen wir Ihnen auch bei der Umbuchung auf eine andere Reise im selben Kalenderjahr.</p>
<h2>Wenn wir stornieren</h2>
<p>Wir erstatten alle erhaltenen Zahlungen. Damit sind alle Ansprüche abgegolten.</p>
<h2>Änderungen und nicht genutzte Leistungen</h2>
<p>Rückerstattungen für gestrichene oder nicht genutzte Leistungen können nicht garantiert werden. Wir entscheiden im Einzelfall.</p>
<h2>Verspätete Ankunft oder Nichterscheinen</h2>
<p>Wenn Sie nicht rechtzeitig ankommen oder nicht im Hotel einchecken, fällt eine No-Show-Gebühr an. Sie variiert je nach Art der Leistung.</p>
<h2>So beantragen Sie eine Rückerstattung</h2>
<p>Schreiben Sie an ${MAIL} und nennen Sie Ihren Namen, die Reise und Ihre Reisedaten.</p>`,
  ko: `<p>이 페이지는 저희 <a href="/terms/">이용약관</a> 중 취소 및 환불에 관한 내용을 요약한 것입니다. 두 내용이 다를 경우 이용약관이 우선합니다.</p>
<h2>예약금 및 잔금</h2>
<p>예약을 확정하려면 패키지 요금의 50%를 예약금으로 납부하셔야 합니다. 잔금은 출발 21일 전까지 납부하셔야 합니다. 기한 내에 납부되지 않으면 예약이 취소된 것으로 간주될 수 있습니다.</p>
<h2>고객님께서 취소하시는 경우</h2>
<p>서면으로 알려 주십시오. 취소 수수료는 예약하신 서비스의 종류에 따라 다르므로, 고객님의 예약에 어떤 수수료가 적용되는지 저희에게 문의해 주십시오. 같은 해 안의 다른 여행으로 변경하실 수 있도록 기꺼이 도와드리겠습니다.</p>
<h2>저희가 취소하는 경우</h2>
<p>받은 모든 금액을 환불해 드립니다. 이로써 모든 청구가 완전히 정산된 것으로 봅니다.</p>
<h2>변경 및 미이용 서비스</h2>
<p>패키지에서 제외되었거나 이용하지 않은 서비스에 대한 환불은 보장되지 않습니다. 경우에 따라 개별적으로 결정합니다.</p>
<h2>늦은 도착 또는 노쇼</h2>
<p>제시간에 도착하지 않으시거나 호텔에 체크인하지 않으시면 노쇼 수수료가 부과됩니다. 수수료는 서비스의 종류에 따라 다릅니다.</p>
<h2>환불 요청 방법</h2>
<p>성명, 투어명 및 여행 날짜를 적어 ${MAIL}로 보내 주십시오.</p>`
};
