@extends($activeTemplate . 'layouts.frontend')

@section('content') 

@push('style')
<style>
    /* ── Sidebar ── */
    .agreement-sidebar {
        position: sticky;
        top: 90px;
        max-height: calc(100vh - 110px);
        overflow-y: auto;
        scrollbar-width: thin;
    }
    .agreement-sidebar::-webkit-scrollbar { width: 4px; }
    .agreement-sidebar::-webkit-scrollbar-thumb { background: #ccc; border-radius: 4px; }

    .toc-nav .toc-link {
        display: block;
        padding: 6px 12px;
        color: #555;
        font-size: 13px;
        border-left: 3px solid transparent;
        text-decoration: none;
        line-height: 1.4; 
        transition: all .2s;
    }
    .toc-nav .toc-link:hover  { color: var(--base-color); background: #f8f9fa; border-left-color: var(--base-color); }
    .toc-nav .toc-link.active { color: var(--base-color); font-weight: 600; border-left-color: var(--base-color); background: #f0f4ff; }
    .toc-nav .toc-sub { padding-left: 10px; }
    .toc-section-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .6px;
        color: #999;
        padding: 10px 12px 4px;
    }

    /* ── Main content ── */
    .agreement-section { scroll-margin-top: 100px; }
    .agreement-section h4 {
        font-weight: 700;
        font-size: 1rem;
        color: #222;
        padding: 14px 0 8px;
        border-bottom: 2px solid var(--base-color);
        margin-bottom: 14px;
    }
    .agreement-section h5 {
        font-weight: 600;
        font-size: .9rem;
        color: #333;
        margin: 16px 0 8px;
    }
    .agreement-section p,
    .agreement-section li { font-size: .925rem; color: #444; line-height: 1.75; }
    .agreement-section ol,
    .agreement-section ul { padding-left: 1.4rem; }
    .doc-divider { border: none; border-top: 1px dashed #ddd; margin: 28px 0; }

    /* ── Download button ── */
    .download-bar {
        position: sticky;
        bottom: 0;
        background: #fff;
        border-top: 1px solid #eee;
        padding: 14px 0;
        z-index: 10;
    }

    /* ── Print ── */
    @media print {
        .agreement-sidebar, .download-bar, header, footer, nav { display: none !important; }
        .col-lg-9 { width: 100% !important; flex: 0 0 100% !important; max-width: 100% !important; }
        .agreement-section h4 { border-bottom: 1px solid #000; }
        body { font-size: 12pt; }
    }
</style>
@endpush

<div class="bg-light py-5">
    <div class="container">
        <div class="row g-4">

            {{-- ────────────────── SIDEBAR ────────────────── --}}
            <div class="col-lg-3 d-none d-lg-block">
                <div class="card shadow-sm border-0 agreement-sidebar">
                    <div class="card-body p-0">
                        <div class="px-3 py-3 border-bottom">
                            <h6 class="mb-0 fw-bold">Contents</h6>
                        </div>
                        <nav class="toc-nav py-2" id="tocNav">
                            <a class="toc-link" href="#procedure">Stockist System Procedure</a>
                            <a class="toc-link" href="#application-form">Application for Stockist</a>
                            <a class="toc-link" href="#declaration">Declaration</a>

                            <div class="toc-section-label">Code of Ethics</div>
                            <a class="toc-link" href="#ethics">Code of Ethics for Stockist</a>

                            <div class="toc-section-label">Rules of Conduct</div>
                            <a class="toc-link toc-sub" href="#rules-application">1. Application for Stockist</a>
                            <a class="toc-link toc-sub" href="#rules-death">2. Death &amp; Inheritance</a>
                            <a class="toc-link toc-sub" href="#rules-responsibilities">3. Responsibilities &amp; Duties</a>
                            <a class="toc-link toc-sub" href="#rules-termination">4. Termination / Cancellation</a>
                            <a class="toc-link toc-sub" href="#rules-tampering">5. Tampering with Property</a>
                            <a class="toc-link toc-sub" href="#rules-tax">6. Tax &amp; Government Fees</a>
                            <a class="toc-link toc-sub" href="#rules-quality">7. Product Quality Guarantee</a>

                            <div class="toc-section-label">Stockist Agreement</div>
                            <a class="toc-link" href="#acknowledgement">Acknowledgement</a>
                            <a class="toc-link" href="#agreement-intro">Stockist Agreement</a>
                            <a class="toc-link toc-sub" href="#obligations">Obligations of the Parties</a>
                            <a class="toc-link toc-sub" href="#principal-obligations">Principal's Obligations</a>
                            <a class="toc-link toc-sub" href="#stockist-obligations">Stockist's Obligations</a>
                            <a class="toc-link toc-sub" href="#duration">Duration</a>
                            <a class="toc-link toc-sub" href="#agreed-terms">Agreed Terms</a>
                            <a class="toc-link toc-sub" href="#records-audits">Records / Periodic Audits</a>
                            <a class="toc-link toc-sub" href="#assignment">Assignment</a>
                            <a class="toc-link toc-sub" href="#return-policy">Return Policy</a>
                            <a class="toc-link toc-sub" href="#agreement-termination">Termination</a>
                            <a class="toc-link toc-sub" href="#dispute-resolution">Dispute Resolution</a>
                        </nav>
                    </div>
                </div>
            </div>

            {{-- ────────────────── MAIN CONTENT ────────────────── --}}
            <div class="col-lg-9">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 p-md-5">

                        {{-- Page title --}}
                        <div class="mb-4 pb-3 border-bottom">
                            <h3 class="fw-bold mb-1">Nutry Lyfe Enterprise</h3>
                            <p class="text-muted mb-0">Stockist Agreement &amp; Memorandum of Understanding</p>
                        </div>

                        {{-- 1. Stockist System Procedure --}}
                        <div class="agreement-section" id="procedure">
                            <h4>Nutry Lyfe Enterprise Stockist System Procedure</h4>
                            <p>A prospective stockist of Nutry Lyfe must:</p>
                            <ol>
                                <li>Be an Elite registered member of Nutry Lyfe.</li>
                                <li>Indicate interest in becoming a stockist of Nutry Lyfe.</li>
                                <li>Review and accept the Terms and Conditions.</li>
                                <li>Undergo interview/screening and physical verification of proposed office address.</li>
                                <li>Pay the required Stockist Fee.</li>
                                <li>Receive New Stockist Orientation/Training.</li>
                                <li>Receive the first supply of products.</li>
                            </ol>
                        </div>

                        <hr class="doc-divider">

                        {{-- 2. Application for Stockist --}}
                        <div class="agreement-section" id="application-form">
                            <h4>Application for Stockist in Nigeria</h4>
                            <p>I/We expressly undertake to bind myself/ourselves to the Company's terms and conditions, including her business and operating standards.</p>
                            <p>I/We understand that the final decision as regards this application rests with the company.</p>
                            <div class="row g-3 mt-1">
                                <div class="col-md-6"><strong>Applicant Name:</strong> ___________________________</div>
                                <div class="col-md-6"><strong>Business Name:</strong> ___________________________</div>
                                <div class="col-md-6"><strong>Username:</strong> ___________________________</div>
                                <div class="col-md-6"><strong>No of Slots:</strong> ___________________________</div>
                                <div class="col-12"><strong>Business Address:</strong> _______________________________________________</div>
                                <div class="col-12"><strong>Residential Address:</strong> _______________________________________________</div>
                                <div class="col-md-6"><strong>Telephone No (Office):</strong> ___________________________</div>
                                <div class="col-md-6"><strong>Mobile No:</strong> ___________________________</div>
                                <div class="col-12"><strong>E-mail:</strong> _______________________________________________</div>
                            </div>
                        </div>

                        <hr class="doc-divider">

                        {{-- 3. Declaration --}}
                        <div class="agreement-section" id="declaration">
                            <h4>Declaration</h4>
                            <p>I/We residing at the above-mentioned address formally signify my/our interest to apply for a Stockist at the above-named address. I/We hereby declare that the above information provided by me/us are true and correct to the best of my/our knowledge and the company reserves the express right to disapprove my/our application for any misrepresentation thereof.</p>
                            <p>I/We further declare that the information given is true and shall undertake to promptly inform Nutry Lyfe Enterprise of any change thereof and I/we undertake to furnish Nutry Lyfe with further information if required.</p>
                            <div class="row mt-3">
                                <div class="col-md-4"><strong>Signature of Applicant:</strong><br>___________________________</div>
                                <div class="col-md-4"><strong>Head of Administration:</strong><br>___________________________</div>
                                <div class="col-md-4"><strong>Date:</strong><br>___________________________</div>
                            </div>
                            <p class="text-muted mt-3"><em>Applicants are advised to keep a copy of the filled application for further reference.</em></p>
                        </div>

                        <hr class="doc-divider">

                        {{-- 4. Code of Ethics --}}
                        <div class="agreement-section" id="ethics">
                            <h4>Code of Ethics for Stockist</h4>
                            <p>Being a Stockist of Nutry Lyfe, I agree to conduct my Nutry Lyfe business according to the following ethical guidelines:</p>
                            <p><strong>As a Nutry Lyfe Stockist:</strong></p>
                            <ol>
                                <li>I will guide and treat all my co-distributors professionally.</li>
                                <li>I will respectfully observe &amp; uphold the CORE VALUES of Nutry Lyfe.</li>
                                <li>I will present the Nutry Lyfe Products and business to all clients/distributors with honesty and integrity and I will use only approved Nutry Lyfe Publications and Presentation materials.</li>
                                <li>I will readily &amp; politely uphold all the guidelines and procedures outlined in official publications at any presentation of Nutry Lyfe.</li>
                                <li>I will conduct my business and activities in such a manner, reflecting the highest standards of integrity and openness, and responsibly serving all distributors with equity and selflessness at all times.</li>
                                <li>I will accept and execute my responsibilities as a Nutry Lyfe Stockist with professionalism, setting good examples for business.</li>
                                <li>I will protect the image of the company during all my Nutry Lyfe presentations &amp; activities by using the approved compensation plans &amp; products presentation materials ONLY.</li>
                                <li>It is part of my responsibility to guide and help the distributors to learn the principles and core values of Nutry Lyfe, her Code of Ethics, Rules of Conduct, product presentation, and compensation plan as success tools in building their Nutry Lyfe businesses.</li>
                                <li>It is part of my responsibility to motivate the distributors to take initiatives and attend company seminars to maximize their potential and business goals.</li>
                                <li>I will promote the spirit of teamwork, unity and healthy relationship among all distributors.</li>
                            </ol>
                            <div class="row mt-3">
                                <div class="col-md-4"><strong>Date:</strong> ___________________________</div>
                                <div class="col-md-4"><strong>Signature:</strong> ___________________________</div>
                            </div>
                        </div>

                        <hr class="doc-divider">

                        {{-- 5. Rules of Conduct header --}}
                        <div class="mb-3">
                            <h4 class="fw-bold" style="border-bottom:none; padding-bottom:0;">Nutry Lyfe Enterprise Rules of Conduct for Stockist</h4>
                            <p class="mt-2">Any violation of the below-stated Rules of Conduct may result in some penalties or possible termination of the Stockist Agreement between the Stockist and NUTRY LYFE.</p>
                            <p>NUTRY LYFE ENTERPRISE reserves the right to modify and make any amendments to these Rules whenever the company deems it proper and necessary.</p>
                        </div>

                        {{-- Rule 1 --}}
                        <div class="agreement-section" id="rules-application">
                            <h4>1. Application for Stockist</h4>
                            <ol type="a">
                                <li>Any Company/Corporation, Proprietor/Partnership, Private or Limited Liability Company can apply as a Stockist and such MUST have been fully registered under an active member of NUTRY LYFE with an ELITE account.</li>
                                <li>An applicant must personally fill and complete the application form, duly signed in clear &amp; legible BLOCK letters to signify their acceptance of all the terms, rules, and regulations of NUTRY LYFE ENTERPRISE. Incomplete information renders the application void.</li>
                                <li>Upon approval, payment for Stockist should be made within seven (7) working days from the date of approval.</li>
                                <li>Application for multiple Stockists is not allowed.</li>
                                <li>Application for Stockist is not allowed if the quota for a city or state is filled up.</li>
                                <li>Each Metropolis is entitled to one MEGA STORES and four to five SERVICE CENTRES; nevertheless, an area widely spread and more densely populated than others can have additional MEGA STORES and SERVICE CENTERS as in the case of cities like LAGOS, ABUJA, KANU, and PORT HARCOURT.</li>
                            </ol>
                        </div>

                        <hr class="doc-divider">

                        {{-- Rule 2 --}}
                        <div class="agreement-section" id="rules-death">
                            <h4>2. Death and Inheritance</h4>
                            <ol type="a">
                                <li>In the event of the demise of the Stockist, the Stockist agreement shall be reserved for the legal heirs of the deceased.</li>
                                <li>The heir shall submit legal proof of heirship to the company along with an application stating their request to take over ownership of the Stockist business. The company, however, reserves the right to approve/disapprove the request after proper investigation and verification.</li>
                            </ol>
                        </div>

                        <hr class="doc-divider">

                        {{-- Rule 3 --}}
                        <div class="agreement-section" id="rules-responsibilities">
                            <h4>3. Responsibilities and Duties</h4>
                            <ol type="a">
                                <li>A stockist is an independent business entity. Hence, he/she is not an employee of the company.</li>
                                <li>A stockist shall not use NUTRY LYFE's name, logo, slogan, trademark, and trade names without the consent of the company.</li>
                                <li>Valid complaints should be written and addressed to NUTRY LYFE for consideration. Final decision rests with the company.</li>
                                <li>All Health Products of NUTRY LYFE are natural and have no therapeutic claims. All distributors, Stockists, and business centers herein undertake to shoulder all responsibilities, liabilities, and damages that may arise from any misinterpretation or misrepresentation of the NUTRY LYFE brand and health products.</li>
                            </ol>
                        </div>

                        <hr class="doc-divider">

                        {{-- Rule 4 --}}
                        <div class="agreement-section" id="rules-termination">
                            <h4>4. Termination / Cancellation of Distributorship</h4>
                            <ol type="a">
                                <li>NUTRY LYFE reserves the right to terminate the Stockist Agreement for non compliance, breach or violation of any of the stated code of ethics and rules and regulations and policies of NUTRY LYFE.</li>
                                <li>Major offences that could lead to termination of the Stockist agreement include but are not limited to the following:
                                    <ul class="mt-2">
                                        <li>Retailing or selling outside the network without servicing the distributors.</li>
                                        <li>Demarketing NUTRY LYFE distributors and wooing them into other MLM/Network/Direct Selling companies.</li>
                                        <li>Engaging in fraudulent business activities with company staff, stockists, and distributors.</li>
                                    </ul>
                                </li>
                            </ol>
                        </div>

                        <hr class="doc-divider">

                        {{-- Rule 5 --}}
                        <div class="agreement-section" id="rules-tampering">
                            <h4>5. Tampering with Company's Property</h4>
                            <ol type="a">
                                <li>Tampering with documents such as Stockist Application Form, Company invoices, or related documents to be duly filled and signed is strictly prohibited.</li>
                            </ol>
                        </div>

                        <hr class="doc-divider">

                        {{-- Rule 6 --}}
                        <div class="agreement-section" id="rules-tax">
                            <h4>6. Tax Deduction and Government Fees</h4>
                            <ol type="a">
                                <li>All statutory taxes, VAT, and fees related to the Stockist that may be required by the Local Govt. Area, State, and Federal Governments are to be borne by the Stockist.</li>
                            </ol>
                        </div>

                        <hr class="doc-divider">

                        {{-- Rule 7 --}}
                        <div class="agreement-section" id="rules-quality">
                            <h4>7. Product Quality Guarantee</h4>
                            <p>Products promoted by NUTRY LYFE ENTERPRISE are guaranteed to be of the highest quality. In case you encounter problems with the product, you must bring it to the Head office, together with your written statement and explanations and such will be replaced.</p>
                        </div>

                        <hr class="doc-divider">

                        {{-- Acknowledgement --}}
                        <div class="agreement-section" id="acknowledgement">
                            <h4>Acknowledgement</h4>
                            <p>I/We hereby confirm that I/We have read and accepted the Terms and Conditions of NUTRY LYFE ENTERPRISE. I/We acknowledge that NUTRY LYFE ENTERPRISE reserves the right to cancel the Stockist Agreement for any violation of the above policies, rules, and regulations committed by the undersigned.</p>
                            <div class="row mt-3">
                                <div class="col-md-4"><strong>Date:</strong> ___________________________</div>
                                <div class="col-md-4"><strong>Signature:</strong> ___________________________</div>
                            </div>
                        </div>

                        <hr class="doc-divider">

                        {{-- Stockist Agreement Intro --}}
                        <div class="agreement-section" id="agreement-intro">
                            <h4>Nutry Lyfe Enterprise Stockist Agreement</h4>
                            <p>This agreement is made on _______ Day of _________ between <strong>Nutry Lyfe Enterprise</strong>, a Multilevel Marketing Company, having its office at 89, Atiku Abubakar Avenue Uyo, Akwa Ibom State, Nigeria, hereinafter referred to as the <strong>"Principal"</strong> of the first part. And ______________________________ a Proprietorship/Partnership, Private or Limited Liability Company having its office at ______________________________ hereinafter referred to as the <strong>"Stockist"</strong> of the second part.</p>
                            <p>Whereas the Principal is interested in appointing a Stockist for the agreed area of _________________________________________ and the Stockist is interested in being appointed as the Principal's Stockist. Stockist approached the Principal to act as the Stockist to which the Principal has agreed to do on terms and conditions given hereunder:</p>
                        </div>

                        <hr class="doc-divider">

                        {{-- Obligations --}}
                        <div class="agreement-section" id="obligations">
                            <h4>Obligations of the Parties</h4>
                            <p>Generally, it is agreed and understood that the Parties would actively cooperate towards ensuring a mutually beneficial relationship concerning the supply and stocking of the products made available by the Principal to the Stockist. To this end, the Parties shall perform the obligations specified herein:</p>
                        </div>

                        <hr class="doc-divider">

                        {{-- Principal Obligations --}}
                        <div class="agreement-section" id="principal-obligations">
                            <h4>Principal's Obligations</h4>
                            <p>Upon the terms and subject to the conditions herein, the obligations of the Principal shall be as described below:</p>
                            <ol type="A">
                                <li>Upon confirmation of payment of Two Million, Five Hundred Thousand Naira Only (₦2,500,000), Five Million Naira Only (₦5,000,000) or Ten Million Naira Only (₦10,000,000) of desired entry level by the Stockist.</li>
                                <li>The Principal shall supply the requested quantity of Nutry Lyfe products to the Stockist within two weeks of payment by the Stockist. If such quantity requested by the Stockist is unable to be supplied, the Principal shall notify the Stockist within reasonable time on the unavailability of the product(s).</li>
                                <li>The Principal shall be responsible for the first delivery/waybill charges from the head office to the SERVICE CENTRE and MEGA STORES. <br><em>NOTE: After the first delivery, it becomes a 50% shared responsibility between the PRINCIPAL and the STOCKIST.</em></li>
                                <li>The Principal shall pay a monthly commission of <strong>2.5%</strong> to a MINI STORE, <strong>5%</strong> for SERVICE CENTRE and <strong>9%</strong> for MEGA STORE in monetary terms into the designated bank account of the Stockist of all Nutry Lyfe products shipped out of the Stockist's store/warehouse to distributors. <br><em>NOTE: This commission is predicated upon the cost price of each product.</em></li>
                                <li>In the event of price change, the Principal shall communicate to the Stockist within a reasonable time (1 Week) of such changes and shall thereafter make available to the Stockist a price list reflecting the change.</li>
                                <li>The Principal shall have the discretion at any time to distribute free items and promotional materials to the Stockist to aid its business development.</li>
                            </ol>
                        </div>

                        <hr class="doc-divider">

                        {{-- Stockist Obligations --}}
                        <div class="agreement-section" id="stockist-obligations">
                            <h4>Stockist's Obligations</h4>
                            <p>Upon the terms and subject to the conditions herein, the obligations of the Stockist shall be as described below:</p>
                            <ol type="A">
                                <li>The Stockist shall make full monetary payment of Two Million Five Hundred Thousand Naira Only (₦2,500,000), Five Million Naira Only (₦5,000,000) or Ten Million Naira Only (₦10,000,000) into the Principal's designated bank account for the products.</li>
                                <li>The Stockist shall request for products by sending a screenshot of his or her Stockist back office stock inventory window.</li>
                                <li>The Stockist shall dispatch products to distributors at an extra cost cognizance of the logistics incurred by the stockist.</li>
                                <li>The Stockist shall attend and participate in all approved online Stockist training. In the event that the Stockist is unable to attend such trainings, prior written consent must be sought and obtained from the Principal or his representative.</li>
                                <li>Upon receipt of the products from the Principal's warehouse, the Stockist has the sole responsibility to keep the products safe and shall be personally liable for any damage to or loss of the products.</li>
                            </ol>
                        </div>

                        <hr class="doc-divider">

                        {{-- Duration --}}
                        <div class="agreement-section" id="duration">
                            <h4>Duration</h4>
                            <p>The Parties agree that this Agreement shall become effective on the date of execution by the Parties and shall endure until either of the parties decides to terminate this agreement. This agreement can only be terminated by the provisions of this agreement.</p>
                        </div>

                        <hr class="doc-divider">

                        {{-- Agreed Terms --}}
                        <div class="agreement-section" id="agreed-terms">
                            <h4>Provided Always and It Is Agreed as Follows</h4>
                            <ol>
                                <li>The Stockist is hereby restrained from supplying the Principal's products to only members of his network team but to all distributors.</li>
                                <li>The parties agree that payments made for the supply of products are non-refundable. In the event of termination, the Stockist loses all rights enjoyed by a Stockist while the Principal supplies backlog of products to the Stockist.</li>
                                <li>The parties agree that the Stockist is not a staff of the Principal and therefore, is not entitled to benefits.</li>
                                <li>The Stockist shall be responsible to clear and unload the company's products and distribute the products to the distributors.</li>
                                <li>Dispatching of products shall be made by the Stockist based on the requirement of distributors presented as an electronic or as a written order or as confirmed by the Principal's authorized person.</li>
                                <li>The Stockist shall also clear and store at their warehouse any product(s) in a damaged condition which may be received from the distributor. The Principal shall issue a disposal instruction in writing in respect thereof. The Stockist is required to maintain proper record of the receipt of such products along with their disposals per the Principal's instruction.</li>
                                <li>The Stockist shall not admit any claim or make any commitment on behalf of the Principal unless such claims have been validated by the Principal and duly communicated to the Stockist from time to time.</li>
                                <li>The Stockist shall take care of the products to avoid theft, pilferage, damage, and exposure to water, moisture, heat, etc. The Stockist shall be responsible for all losses due to such. The Stockist shall have no right on the Principal's products in respect of bill charges of any nature that may remain outstanding. The Stockist shall be responsible for any shortages, losses, or damages to the products for any reason whatsoever.</li>
                                <li>The Stockist shall be responsible for expenses, if any, related to business/sales promotion outside company organised business/sales promotion.</li>
                                <li>Commissions/sales incentives to the Stockist will be paid after deducting the applicable taxes if any as per the tax law.</li>
                            </ol>
                        </div>

                        <hr class="doc-divider">

                        {{-- Records --}}
                        <div class="agreement-section" id="records-audits">
                            <h4>Records / Periodic Audits</h4>
                            <ol>
                                <li>The Stockist shall maintain proper records of the products supplied and given out and any possible backlogs. The Principal has the full right at any given time to verify the records through its representatives.</li>
                                <li>The Stockist shall not destroy the stock list, book of account, vouchers, statements, returns, and other documents or records, electronic or physical, related to the receipt of products, dispatches of products, inventory list, amount collected and expenses incurred and other business-related documents.</li>
                                <li>The Stockist shall permit the Principal's authorized representatives and the auditors so appointed to inspect the said products, storage facility, records, contract, and other related documents relating to the receipts and dispatches of the said products and shall also be responsible to answer and satisfy all such queries as may be raised by the Principal's auditors in the event of product damage and/or reconciliation of discrepancies.</li>
                            </ol>
                        </div>

                        <hr class="doc-divider">

                        {{-- Assignment --}}
                        <div class="agreement-section" id="assignment">
                            <h4>Assignment</h4>
                            <ol>
                                <li>The Stockist shall not assign or otherwise transfer rights, duties, or obligations under this agreement to any other party.</li>
                            </ol>
                        </div>

                        <hr class="doc-divider">

                        {{-- Return Policy --}}
                        <div class="agreement-section" id="return-policy">
                            <h4>Return Policy</h4>
                            <p>It has been the practice to accept return or trade back stocks from stockists and distributors on reasons of damage, spoilage and/or expiry. The Stockist shall handle such returns and also reimburse the replacement under the following terms and conditions:</p>
                            <ol type="A">
                                <li>Once products are received in good condition, there won't be any return.</li>
                                <li>Approval in writing must be taken from the head office of the Principal before the stock is returned. The products returned to the Principal will not be accepted for replacement unless and until the same is checked and investigated.</li>
                                <li>The Stockist is required to send full details of stock (i.e. batch no, date of manufacturing, and relevant invoice number under which it was supplied) to the Principal before returning the stock.</li>
                                <li>The Stockist will take delivery of products from the transporter after checking and verifying the quantity. In the event of damage, shortage, spoilage, etc, the Stockist will procure goods shortage/damage certificate from the transporter. In case of failure to comply with this condition, the liability of any financial loss will be the responsibility of the Stockist.</li>
                                <li>Transportation charges for stock returns shall be borne by the Stockist. The company has the sole discretion for the acceptability of stock returns.</li>
                            </ol>
                        </div>

                        <hr class="doc-divider">

                        {{-- Termination --}}
                        <div class="agreement-section" id="agreement-termination">
                            <h4>Termination</h4>
                            <p>The Principal reserves the right to terminate this Agreement if the Stockist continues to fall liable to major offences as outlined in this Agreement and in the Nutry Lyfe Ethics and Code of Conduct. The Principal will issue a 30-day prior notice to the Stockist. Upon Termination, the Stockist receives a backlog of products.</p>
                        </div>

                        <hr class="doc-divider">

                        {{-- Dispute Resolution --}}
                        <div class="agreement-section" id="dispute-resolution">
                            <h4>Dispute Resolution</h4>
                            <p>In case of any dispute, the designated courts will have the jurisdiction. In witness, whereof the parties hereto have affixed their respective signatures on this agreement in the presence of the witnesses.</p>
                            <div class="row mt-4 g-4">
                                <div class="col-md-6">
                                    <p class="mb-1 fw-semibold">The party of the first part &ndash; Witness:</p>
                                    <p class="mb-1">Name: ___________________________</p>
                                    <p class="mb-1">Signature: ___________________________</p>
                                    <p class="mb-0">Date: ___________________________</p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1 fw-semibold">The party of the second part &ndash; Witness:</p>
                                    <p class="mb-1">Name: ___________________________</p>
                                    <p class="mb-1">Signature: ___________________________</p>
                                    <p class="mb-0">Date: ___________________________</p>
                                </div>
                            </div>
                        </div>

                        {{-- Download bar --}}
                        <div class="download-bar mt-5 text-center">
                            <a href="{{ asset('assets/files/nutrylyfe_mou.pdf') }}"
                               download="Nutrylyfe_Stockist_Agreement.pdf"
                               class="btn btn--base btn-lg px-5">
                                <i class="las la-file-pdf me-2"></i>Download PDF
                            </a>
                        </div>

                    </div>{{-- /card-body --}}
                </div>{{-- /card --}}
            </div>{{-- /col --}}

        </div>{{-- /row --}}
    </div>{{-- /container --}}
</div>

@push('script')
<script>
(function () {
    "use strict";

    // ── Scroll-spy: highlight active sidebar link ──
    const sections = document.querySelectorAll('.agreement-section[id]');
    const tocLinks  = document.querySelectorAll('#tocNav .toc-link');

    function onScroll() {
        let current = '';
        sections.forEach(function (sec) {
            if (window.scrollY >= sec.offsetTop - 130) {
                current = sec.getAttribute('id');
            }
        });
        tocLinks.forEach(function (link) {
            link.classList.remove('active');
            if (link.getAttribute('href') === '#' + current) {
                link.classList.add('active');
                // keep active link visible in sidebar
                link.scrollIntoView({ block: 'nearest' });
            }
        });
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll(); // run once on load
})();
</script>
@endpush

@endsection
