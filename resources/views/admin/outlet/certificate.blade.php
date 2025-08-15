<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service (Merchant) Agreement</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            /* margin: 20px 40px 20px 40px; */
            line-height: 1.6;
        }

        /* h1, h2 {
            text-align: center;
        } */
        p {
            text-align: justify;
        }

        .clause {
            /* margin-left: 120px;
            margin-right: 120px; */
        }
        body {
            font-family: "Playfair Display", serif;
            font-size: 16px;
            font-weight: 400;
            color: #000;
        }
    </style>
</head>

<body>
    <div style="text-align: center;font-size: 15px; padding: 10px;">
        <div style="text-align: center;">
            <img src="data:image/png;base64,{{ base64_encode(file_get_contents($franchisee->logo??asset("subsolutionlogo.png"))) }}"  alt="Logo" style="max-width: 100%; height: auto;">
            {{-- <img src="{{ $franchisee->logo??asset('subsolutionlogo.png') }}" alt="Logo" style="max-width: 100%; height: auto;"> --}}
        </div>
       
       
        {{-- <strong><span style="color: #d22727;">TRANSLOGICS</span> <span style="color: #436086;">SOLUTIONS</span>
        </strong><br> --}}
        <span style="color: #436086;">Logistic Service Provider (B2B & B2C)</span><br><br>
        <strong>Registered Office Address:</strong> {{ !empty($franchisee->address)?$franchisee->address:'GROUND FLOOR, H NO 2105/4-E, PREM NAGAR,
                    PATEL NAGAR, New Delhi, Delhi, 110008' }} {{!empty($franchisee->city)?','.$franchisee->city:''}} {{!empty($franchisee->state)?','.$franchisee->state:''}} {{!empty($franchisee->pincode)?','.$franchisee->pincode:''}}<br>
        <strong>Call us:</strong> {{ $franchisee->franchisee_contact_no??'+91 96435 60413' }}
        <strong>Mail us:</strong> <a href="mailto:{{$franchisee->franchisee_email??'account@subsolution.in'}}">{{$franchisee->franchisee_email??'account@subsolution.in'}}</a><br>
        <strong>Website:</strong> <a href="{{$franchisee->domain??'https://ship.subsolution.in/'}}" target="_blank">{{$franchisee->domain??'https://ship.subsolution.in/'}}</a>
        <strong>GSTN:</strong> {{$franchisee->gst_no??'07AAVCS7706F1ZW'}}
    </div>

    <h3>Service (Merchant) Agreement</h3>

    <p>This Merchant Agreement (the “Agreement”) is made on <b>{{ date('d-m-Y') }}</b> (“Effective Date”) </p>

    <p style="text-align: center;"><strong>BY AND BETWEEN:</strong></p>

    <p><strong>{{$franchisee->franchisee_name??'START UP BUSINESS SOLUTIONS PRIVATE LIMITED'}}</strong>, registered at {{ !empty($franchisee->address)?$franchisee->address:'GROUND FLOOR, H NO 2105/4-E, PREM NAGAR,
                    PATEL NAGAR, New Delhi, Delhi, 110008' }} {{!empty($franchisee->city)?','.$franchisee->city:''}} {{!empty($franchisee->state)?','.$franchisee->state:''}} {{!empty($franchisee->pincode)?','.$franchisee->pincode:''}}, duly
        represented by its Authorized Signatory (hereinafter referred to as “Service Provider” which expression shall,
        unless it be repugnant to the subject or context thereof, mean and include its successors, affiliates and
        assigns) of the <b>FIRST PARTY</b></p>

    <p style="text-align: center;"><strong>AND</strong></p>

    <p><strong>M/S {{$outlet->retailer_name??''}}</strong>, an entity bearing PAN No. {{$outlet->pancard??''}},
        GST No {{$outlet->outlet_gst_number??''}}, having its registered office at
        {{$outlet->outlet_address??''}}, India, hereinafter referred to as “SHIPPER” and (which
        expression shall unless it be repugnant to the context or meaning thereof and be deemed to mean and include its
        associates heirs, executors, administrator, successors and permitted) OF THE OTHER PART</p>

    <p>Service Provider and Company are individually referred to as a “Party” and collectively as the “Parties”.</p>

    <h3>WHEREAS</h3>

    <p>A. The Service Provider is engaged inter alia in the business of delivery of Products (as defined below) to the
        Identified Customers (as defined below) at specified locations.</p>

    <p>B. The Company is engaged in the business of <b>E-commerce</b> or other Enterprises movement (B2B)</p>

    <p>C. The Company is willing and desirous of availing the Services (as defined below) from the Service Provider, on
        the terms and conditions as contained herein.</p>

    <p>D. The Parties now enter into this written agreement to record the terms and conditions agreed to between them in
        respect of the Services and certain rights and obligations inter se the Parties.</p>

    <p><b>NOW THEREFORE</b>, in consideration of the foregoing and other good and valuable consideration, the receipt
        and adequacy of which are hereby expressly acknowledged, the Parties, intending to be legally bound, hereby
        agree as follows:</p>

    <h3>NOW THIS AGREEMENT WITNESSETH AND IT IS HEREBY AGREED BY AND BETWEEN THE PARTIES HERETO AS UNDER:</h3>

    <h4>1. DEFINITIONS</h4>

    <p class="clause"><strong>1.1.</strong> <b>Aggrieved Party</b> shall have the meaning ascribed to it in Clause 12.2.
    </p>
    <p class="clause"><strong>1.2.</strong> <b>Applicable Law/Laws</b> shall include all applicable statutes,
        enactments, acts of legislature, laws, ordinances, rules, bye-laws, regulations, guidelines, policies,
        directions, directives and orders of any Government, and applicable international treaties and regulations, in
        force at the relevant time.</p>
    <p class="clause"><strong>1.3.</strong> <b>Claims</b> shall have the meaning ascribed to it in Clause 11.1.</p>
    <p class="clause"><strong>1.4.</strong> <b>Identified Customer</b> means any person for whom, the Company requests
        the Service Provider to arrange the delivery of Products.</p>
    <p class="clause"><strong>1.5.</strong> <b>Defaulting Party</b> shall have the meaning ascribed to it in Clause
        12.2.</p>
    <p class="clause"><strong>1.6.</strong> <b>Expenses</b> shall have the meaning ascribed to it in Clause 6.2.</p>
    <p class="clause"><strong>1.7.</strong> <b>Field Executive or Courier Field Executives</b> means any person employed
        by the Service Provider for the purpose of delivering the Products.</p>
    <p class="clause"><strong>1.8.</strong> <b>Indemnified Parties</b> shall have the meaning ascribed to it in Clause
        11.1.</p>
    <p class="clause"><strong>1.9.</strong> <b>Indemnifying Parties</b> shall have the meaning ascribed to it in Clause
        11.1.</p>
    <p class="clause"><strong>1.10.</strong> <b>Intellectual Property</b> means all patents, trademarks, logos, permits,
        service marks, brands, trade names, trade secrets, proprietary information and knowledge, technology, computer
        programs, databases, copyrights, licenses, franchises, formulae, designs, rights of confidential information and
        all other intellectual property of all Parties hereto.</p>
    <p class="clause"><strong>1.11.</strong> <b>Invoice</b> shall have the meaning ascribed to it in Clause 6.3.</p>
    <p class="clause"><strong>1.12.</strong> <b>Material Breach</b> shall have the meaning ascribed to it in Clause
        12.2.</p>
    <p class="clause"><strong>1.13.</strong> <b>Product or Products</b> shall mean the goods provided by the Company to
        the Courier Field Executives for the purpose of delivery.</p>
    <p class="clause"><strong>1.14.</strong> <b>Service or Services</b> means the delivery of Products on the request of
        the Company, to the Identified Customers at their desired location.</p>
    <p class="clause"><strong>1.15.</strong> <b>Service Fee</b> shall have the meaning ascribed to it in Clause 6.1.</p>
    <p class="clause"><strong>1.16.</strong> <b>Website</b> means the website of the Service Provider (aggregator) i.e.
        {{$franchisee->domain??'https://ship.subsolution.in/'}}</p>

    <h4>2. SCOPE OF THE AGREEMENT</h4>

    <p class="clause"><strong>2.1.</strong> Subject to the terms and conditions of this Agreement, the Company hereby
        engages the Service Provider, on an exclusive basis and the Service Provider accepts such engagement, for
        providing the Services as per the terms of this Agreement.</p>

    <p class="clause"><strong>2.2.</strong> During the Term, the Company shall avoid availing services identical or
        similar to the Services, from any person other than the Service Provider.</p>

    <p class="clause"><strong>2.3.</strong> The Service Provider shall provide the Services on an “as and is required”
        basis.</p>

    <h4>3. MANNER OF PROVIDING THE SERVICES</h4>

    <p class="clause"><strong>3.1.</strong> The Company shall request the Service Provider for the Services as and when
        required, either through a call on a designated phone number of the Service Provider or directly through the
        Website. Provided that the Company may also request for the Services in any other manner provided on the
        Website.</p>

    <p class="clause">On the request made by the Company in the manner provided above, the Service Provider shall ensure
        that a Courier Field Executive shall be available with the Company to provide the Services.</p>

    <p class="clause"><strong>3.2.</strong> The Courier Field Executive shall be available within a reasonable time
        depending on the availability of the Courier Field Executives and other circumstances.</p>

    <p class="clause"><strong>3.3.</strong> The Company shall hand over the duly packaged Product to the Courier Field
        Executive.</p>

    <p class="clause"><strong>3.4.</strong> The Courier Field Executive shall be required to deliver the Product to the
        Identified Customer within a reasonable time or such time as may be indicated in advance by the Company.
        Provided, however, if there are any delays in delivery of the Product to the Identified Customer on account of
        bad weather, heavy or congested traffic or similar conditions, then neither the Service Provider nor the Courier
        Field Executive shall be responsible for any such delays.</p>

    <p class="clause"><strong>3.5.</strong> In the event of the Identified Customer cancelling its order for the Product
        while the Product is in transit or upon non-delivery of the Product due to the absence of the Identified
        Customer at the specified location, the Courier Field Executive shall return the Product to the Company. Upon
        return of the Product, the Company shall pay such amounts to the First Party as provided in Schedule I.</p>

    <h3>4. ROLES AND RESPONSIBILITIES OF THE SERVICE PROVIDER</h3>

    <p class="clause"><strong>4.1.</strong> Quality of Service. The Service Provider shall make reasonable endeavours
        that the Services are performed in a professional and competent manner, consistent with industry standards
        reasonably applicable to such services.</p>

    <p class="clause"><strong>4.2.</strong> Performance of Services. The Service Provider and not the Company shall have
        the right to control the manner and means by which the Services are to be completed by the Service Provider
        pursuant to this Agreement. The Service Provider shall also retain the right to ensure that the Services are
        being performed according to the agreed specifications.</p>

    <p class="clause"><strong>4.3.</strong> The Service Provider shall ensure that:</p>

    <p class="clause"><strong>4.3.1.</strong> The Courier Field Executive shall be available with the Company within a
        reasonable time when required by the Company for providing the Service. However, the Service Provider shall
        reserve the right to reject the request made by the Company in cases of non-availability of Courier Field
        Executives at that point of time.</p>

    <p class="clause"><strong>4.3.2.</strong> The Products given by the Company are delivered timely and in good
        condition to the Identified Customer.</p>

    <p class="clause"><strong>4.3.3.</strong> Only for Ecommerce - The money collected from the company’s clients for
        the cash on delivery orders will be transferred to the company’s account on a weekly basis (Delivery +8 Days).
    </p>

    <h4>5. ROLES AND RESPONSIBILITIES OF THE COMPANY</h4>

    <p class="clause"><strong>5.1.</strong> The Company shall ensure the availability of the Products before making a
        request to the Service Provider for a Courier Field Executive.</p>

    <p class="clause"><strong>5.2.</strong> The Company shall duly intimate to the Service Provider of its change of
        ownership or legal status or its cessation of business.</p>

    <p class="clause"><strong>5.3.</strong> The Company shall ensure that:</p>

    <p class="clause"><strong>5.3.1.</strong> The products which are banned or declared illegal or the transportation of
        such products which require a license under the law, shall not be shipped through the packaged packet.</p>

    <p class="clause"><strong>5.3.2.</strong> At the time of handing the products to the Courier Field Executive, the
        products are in good condition.</p>

    <p class="clause"><strong>5.3.3.</strong> The Company does not carry on activities, which are banned or illegal or
        immoral under the Applicable Laws.</p>

    <p class="clause"><strong>5.3.4.</strong> The Company is solely liable for products shipped through Service
        Provider. In the case of any product mismatch/quality issue, Service Provider shall not be liable.</p>

    <p class="clause"><strong>5.4.</strong> In the event of any consumer complaint/dispute, the cases will be sent to
        the Company and it will be the sole responsibility of the Company to resolve such cases within 24 hours of
        receiving such cases. In case of any failure to resolve such cases, the Service Provider reserves the right to
        take appropriate action.</p>

    <h4>6. SERVICE FEES</h4>

    <p class="clause"><strong>6.1.</strong> Service Fee. Starting from the Effective Date, as consideration in lieu of
        the Services provided by the Service Provider, the Company shall make a payment on a per order basis in the
        manner as set out in <b>Schedule I</b> of this Agreement. (<b>"Service Fee"</b>).</p>

    <p class="clause"><strong>6.2.</strong> Expenses. For all the expenses to be incurred by the Service Provider for
        the purpose of providing the Services pursuant to this Agreement, the Service Provider shall submit an expense
        report with the Company. The expense report shall contain a brief summary/breakup of the expenses incurred/to be
        incurred and receipts thereof. The expenses shall be paid in terms of Clause 6.3, within 5 days of the expense
        report. (<b>“Expenses”</b>).</p>

    <p class="clause"><strong>6.3.</strong> Invoice. The Service Provider shall generate and submit invoices to the
        Company for the Consideration and the Expenses on a per order basis, along with the relevant documentary proofs
        (<b>“Invoice”</b>). The Invoice shall be payable as soon as the Company receives such receipt.</p>

    <p class="clause"><strong>6.4.</strong> Taxes. 18% GST will be applicable on the Invoice as per the Government
        norms. If any further changes or add-ons by the government in the rate of tax, the same will be automatically
        applicable according to the announced date.</p>

    <h4>7. DISPUTES REGARDING PRODUCTS/SERVICES</h4>

    <p class="clause"><strong>7.1.</strong> The Service Provider shall not be responsible for any claims in connection
        with the late delivery of the Products. Provided the late delivery is reasonable and caused by unforeseen
        situations.</p>

    <p class="clause"><strong>7.2.</strong> The Service Provider shall not be responsible for any damage caused to the
        Product or if the Product is harmed in any other manner before it comes into the possession of the Courier Field
        Executives.</p>

    <p class="clause"><strong>7.3.</strong> The Service Provider shall not be responsible for any damage caused to the
        Product in transit due to improper packaging of the Product (if the product is being packed by the company).</p>

    <h4>8. INTELLECTUAL PROPERTY</h4>

    <p class="clause"><strong>8.1.</strong> The use of their Intellectual Property. Each Party grants the right to use
        their Intellectual Property to the other Party solely for the purpose of providing the Facility under the terms
        of this Agreement.</p>

    <p class="clause"><strong>8.2.</strong> Nothing contained in this Agreement constitutes a license in favour of the
        Company to use trademarks owned by the Service Provider such as trademarks, service marks or logos, and any use
        by the Company of the same shall be only with the prior written permission of the Service Provider, as the case
        maybe.</p>

    <h4>9. REPRESENTATIONS AND WARRANTIES</h4>

    <p class="clause"><strong>9.1.</strong> <b>Representation by the Company:</b> The Company has obtained all
        governmental, statutory, regulatory or other consents, licences, authorisations, required to enter into and
        perform its obligations under this Agreement.</p>

    <p class="clause"><strong>9.2.</strong> Each Party represents to the other Party hereto that:</p>

    <p class="clause"><strong>9.2.1.</strong> Such Party has the full power and authority to enter into, execute and
        deliver this Agreement and to perform the transactions contemplated hereby and such Party is duly incorporated
        or organized with limited liability and existing under the laws of the jurisdiction of its incorporation or
        organization;</p>

    <p class="clause"><strong>9.2.2.</strong> The execution and delivery by such Party of this Agreement and the
        performance by such Party of the transactions contemplated hereunder has been duly authorized by all necessary
        corporate, statutory, contractual or other action of such Party.</p>

    <h4>10. CONFIDENTIALITY</h4>

    <p>All communications between the Parties and/or any of them and all confidential information given to or received
        by any of them from any other, and all information concerning the business transactions and the financial
        arrangements of any Party with any entity or person with whom any of them is in a confidential relationship with
        regard to the matter in question which comes to the knowledge of the recipient, shall be kept confidential by
        the recipient unless or until the recipient can reasonably demonstrate that any such communication or
        confidential information is in the public domain through no fault of its own, or is required to be disclosed
        pursuant to the obligations of extant laws. If it is in the public domain, this obligation shall then cease in
        relation to the specific information concerned only.</p>

    <h4>11. INDEMNITY</h4>

    <p class="clause"><strong>11.1.</strong> Each Party (<b>“Indemnifying Party”</b>) agrees to indemnify, defend, save
        and hold harmless the other Party, its owner, agents, officers and employees (<b>“Indemnified Parties”</b>) from
        and against all liabilities, damages, judgments, claims, costs and expenses (including, but not limited to,
        reasonable attorneys’ fees) (<b>“Claims”</b>) incurred by the Indemnified Parties as a result of or arising out
        of (i) any breach of terms of this Agreement or of any applicable law, rules, regulations or orders of any
        statutory, judicial, quasi-judicial or other competent authority; or (ii) any action taken by any government or
        other statutory, judicial, quasi-judicial or other competent authority against the Indemnified Parties for any
        breach or default by the Indemnifying Party; or (iii) any Material Breach, or (iv) any action taken by any third
        party against the Indemnified Parties for violation of any third party rights, including third party
        intellectual property rights, by the Indemnifying Party.</p>

    <p class="clause"><strong>11.2.</strong> Notwithstanding anything contained in clause 11.1 of the Agreement, the
        liability of the Service Provider for any Claims arising out of this Agreement shall not exceed Rs.2500/-.</p>

    <h4>12. TERM AND TERMINATION</h4>

    <p class="clause"><strong>12.1.</strong> This Agreement shall come into force from the Effective Date mentioned in
        this Agreement and shall be valid for a period of 1 year, and thereafter it can be renewed for such successive
        terms as mutually decided by the Parties. Either Party can terminate the Agreement at any time prior to the
        expiry of the term for any reason whatsoever by providing an advance notice of 30 (thirty days).</p>

    <p class="clause"><strong>12.2.</strong> If at any time after the Effective Date, there is a breach of any
        warranties by the Company; or there is any breach or non-fulfilment by the Company (<b>“Defaulting Party”</b>)
        of its obligations under this Agreement then the Service Provider (<b>“Aggrieved Party”</b>) may deliver a
        written notice to Defaulting Party which notice shall specify a period of 15 days from the date of such notice
        to remedy a breach, deficiency or matter that is capable of being cured, and during such day period the
        Defaulting Party shall have the opportunity to remedy such breach, deficiency or matter. If the Defaulting Party
        does not remedy the relevant breach, deficiency or matter to the reasonable satisfaction of the Aggrieved Party
        by the end of the 15-day period, or if the relevant breach, deficiency or matter is incapable of being cured, a
        <b>“Material Breach”</b> shall be deemed to have occurred under this Agreement.</p>

    <p class="clause"><strong>12.3.</strong> Upon the occurrence of a Material Breach:</p>

    <p class="clause"><strong>12.3.1.</strong> All obligations of the Aggrieved Party towards the Defaulting Party shall
        automatically lapse without any further act, deed or thing on the part of any Party;</p>

    <p class="clause"><strong>12.3.2.</strong> The Aggrieved Party may terminate this Agreement at any time, by
        delivering a written notice to the Defaulting Party.</p>

    <p class="clause"><strong>12.4.</strong> The termination rights of the Service Provider under this Clause 12 are in
        addition to, and not exclusive of, any other rights and remedies that the Service Provider may have hereunder,
        at Law or otherwise. The rights of the Service Provider under this Agreement shall continue to be in full force
        and effect until such time that the Service Provider is satisfied in full that all its claims and demands under
        the Agreement have been met to its satisfaction.</p>

    <h4>13. NOTICES</h4>

    <p>All notices and other communications required or permitted hereunder shall be in writing and shall be issued by
        electronic mail with a copy delivered by (i) hand; or (ii) registered or certified mail, postage prepaid; or
        (iii) recognized courier</p>

    <p>If to the Company at:</p>

    <p>Attention:</p>
    <p>Address:</p>
    <p>Telephone: +91</p>
    <p>Email Address:</p>

    <p>If to the Service Provider, at:<strong>{{$franchisee->franchisee_name??'START UP BUSINESS SOLUTIONS PRIVATE LIMITED'}}</strong></p>

    <p>Attention: {{$outlet->retailer_name??''}}</p>

    <p>Communication Address: {{ !empty($franchisee->address)?$franchisee->address:'GROUND FLOOR, H NO 2105/4-E, PREM NAGAR,
                    PATEL NAGAR, New Delhi, Delhi, 110008' }} {{!empty($franchisee->city)?','.$franchisee->city:''}} {{!empty($franchisee->state)?','.$franchisee->state:''}} {{!empty($franchisee->pincode)?','.$franchisee->pincode:''}}</p>

    <p>Telephone: {{$franchisee->franchisee_mobile_no??'+91 96435 60413'}}</p>

    <p>Email Address: {{$franchisee->franchisee_email??'account@subsolution.in'}}</p>

    <h4>14. MISCELLANEOUS</h4>

    <p class="clause"><strong>14.1.</strong> <strong>Amendment.</strong> No change, alteration, modification, amendment
        or addition to this Agreement shall be effective unless it is in writing and properly signed by both Parties.
    </p>

    <p class="clause"><strong>14.2.</strong> <strong>Assignment.</strong> The Company shall not assign its rights and
        obligations under this Agreement to a third party without the prior written consent of the Service Provider.</p>

    <p class="clause"><strong>14.3.</strong> <strong>Entire Understanding.</strong> This Agreement contains the complete
        and integrated understanding and agreement between the Parties hereto and supersedes any understanding,
        agreement or negotiation, whether oral or written, as set forth herein or in written amendments hereto duly
        executed by both Parties.</p>

    <p class="clause"><strong>14.4.</strong> <strong>Force Majeure.</strong> Neither Party shall be liable for any
        failure or delay in its performance under this Agreement due to reasons beyond its reasonable control, including
        acts of war, acts of God, epidemic, earthquake, flood, riot, embargo, sabotage, governmental act or failure of
        the Internet, provided the delayed party gives the other party prompt notice of the reasons for such cause.</p>

    <p class="clause"><strong>14.5.</strong> <strong>Non-solicitation.</strong> Both Parties agree that during the Term
        and 5 months thereafter, neither Party shall, unless the Party secures the prior written permission of the other
        Party, directly or indirectly through its subsidiaries, affiliates or group companies, induce or attempt to
        induce any employee, officer, director, agent, independent contractor, customer, supplier or other service
        provider of the other Party to terminate its relationship with, or cease providing services or products to, or
        purchasing products from, the other Party.</p>

    <p class="clause"><strong>14.6.</strong> <strong>Dispute Resolution.</strong> Subject to Clause 14.10, all disputes
        arising out of or in relation to this Agreement, including any question regarding its existence, validity or
        termination, which cannot be amicably resolved by the Parties within 15 (fifteen) days of being brought to their
        attention (such 15 (fifteen) day period is referred to as the “Consultation Period”), shall be settled by
        arbitration governed by the provisions of Arbitration and Conciliation Act, 1996. If the parties are not able to
        agree on a sole arbitrator, a panel of three arbitrators shall be appointed wherein each party shall appoint one
        arbitrator within 15 (fifteen) days of the expiry of the Consultation Period, and the two arbitrators together
        shall appoint the presiding arbitrator within 15 (fifteen) days of the appointment of the last of the two
        arbitrators. The venue/seat of Arbitration shall be in Noida, India and the language of arbitration shall be
        English. A dispute shall be deemed to have arisen when either Party notifies the other Party in writing to that
        effect.</p>

    <p class="clause"><strong>14.7.</strong> <strong>Governing Law and Jurisdiction.</strong> Subject to Clause 14.6,
        this Agreement shall, in all respects, be governed by and construed in all respects in accordance with the laws
        of India without giving effect to conflict of laws principles and shall be subject to the exclusive jurisdiction
        of the courts in Ghaziabad, India.</p>

    <p class="clause"><strong>14.8.</strong> <strong>Attorneys’ Fees and Costs.</strong> Subject to Clause 14.6, if
        court proceedings are required to enforce any provision or to remedy any breach of this Agreement, the
        prevailing Party shall be entitled to an award of reasonable and necessary expenses of litigation, including
        reasonable attorneys’ fees and costs.</p>

    <p class="clause"><strong>14.9.</strong> <strong>Severability.</strong> If any provision of this Agreement is void,
        or is so declared, such provision shall be severed from this Agreement. The Agreement shall otherwise remain in
        full force and effect.</p>

    <p class="clause"><strong>14.10.</strong> <strong>Remedies.</strong> The Company acknowledges, understands and
        agrees that should the Company breach any of its obligations contained in this Agreement, the Service Provider
        shall have the right to fully enforce this Agreement and the Service Provider shall be irreparably harmed and
        entitled to specific performance, including without limitation, an immediate issuance of a temporary restraining
        order or preliminary injunction (without posting a bond) enforcing this Agreement, in addition to a judgment for
        damages caused by any such breach, and to any other remedies provided for by applicable laws.</p>

    <p class="clause"><strong>14.11.</strong> <strong>Counterparts.</strong> This Agreement may be signed upon any
        number of counterparts, whether by original signature or by scan, email or facsimile, with the same effect as if
        the signature to any counterpart was an original signature upon the same instrument.</p>

    <p class="clause"><strong>14.12.</strong> <strong>Waiver.</strong> Waiver by one Party hereto of breach of any
        provision of this Agreement by the other shall not operate or be construed as a continuing waiver.</p>

    <p class="clause"><strong>14.13.</strong> <strong>Mutual Obligations.</strong> Each Party agrees to not knowingly do
        any act or knowingly make any statement, oral or written, which would injure the other party’s business, its
        interest, or its reputation, unless required to do so in a legal proceeding by a competent court with proper
        jurisdiction.</p>

    <p class="clause"><strong>14.14.</strong> <strong>Good Faith.</strong> Each party will act in good faith in the
        performance of its respective duties and responsibilities and will not unreasonably delay or withhold the giving
        of consent or approval required for the other party under this Agreement. Each party will provide an acceptable
        standard of care in its dealings with the other party and its employees.</p>

    <p class="clause"><strong>14.15.</strong> <strong>Survival.</strong> Notwithstanding the foregoing, the provisions
        set forth in Clause 11 (Indemnity), Clause 10 (Confidentiality), Clause 8 (Intellectual Property), Clause 13
        (Notices), Clause 14.5 (Non-Solicitation), Clause 14.6 (Dispute Resolution), Clause 14.7 (Governing Law and
        Jurisdiction), Clause 14.8 (Attorney’s Fees and Costs), Clause 14.10 (Remedies) and Clause 14.15 (Survival)
        shall survive any termination of this Agreement.</p>

    <p class="clause"><strong>14.16.</strong> <strong>Lost Claim.</strong> In case of any loss or damage in the parcel
        caused due to service provider, the service provider will provide the invoice value or 2500 INR whichever is
        lower. The loss or damage of the product will be considered only if there is damage in the product not the
        packaging. Any Liquid, Fragile contents, or damage in the packaging will not entitle the other party to claim
        damages from the service provider.</p>

    <h4>IN WITNESS WHEREOF, the undersigned are duly authorized to execute this Agreement effective as of the date set
        forth herein above.</h4>

    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; text-align: center;">
        <tr>
            <td style="width: 50%; text-align: right;">
                <strong>For the Service Provider</strong>
            </td>
            <td style="width: 50%; text-align: right;">
                <br><br>
                Authorized Signatory<br>
                By: {{ $franchisee->name??'' }}<br>
                Designation: PROPRIETOR
            </td>
        </tr>
        <tr>
            <td style="width: 50%; text-align: right;">
                <strong>For the Company (Customer)</strong>
            </td>

            <td style="width: 50%; text-align: right;">
                <br><br>
                Authorized Signatory<br>
                By: {{$outlet->retailer_name??''}}<br>
                Designation:
            </td>
        </tr>

    </table>

</body>

</html>
