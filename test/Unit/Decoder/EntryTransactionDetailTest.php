<?php

declare(strict_types=1);

namespace Genkgo\TestCamt\Unit\Decoder;

use Genkgo\Camt\Camt053;
use Genkgo\Camt\Decoder\Date;
use Genkgo\Camt\DTO;
use Money\Money;
use PHPUnit\Framework;
use PHPUnit\Framework\Attributes\DataProvider;
use SimpleXMLElement;

class EntryTransactionDetailTest extends Framework\TestCase
{
    public function testItDoesNotAddReferenceIfThereIsNoneInXml(): void
    {
        $detail = $this->createMock(DTO\EntryTransactionDetail::class);

        $detail
            ->expects(self::never())
            ->method('setReference')
            ->with(self::anything());

        $xmlDetail = new SimpleXMLElement('<content></content>');
        (new Camt053\Decoder\EntryTransactionDetail(new Date()))->addReference($detail, $xmlDetail);
    }

    public function testItAddsReferenceIfItIsPresentInXml(): void
    {
        $detail = $this->createMock(DTO\EntryTransactionDetail::class);

        $detail
            ->expects(self::once())
            ->method('setReference')
            ->with(self::isInstanceOf(DTO\Reference::class));

        (new Camt053\Decoder\EntryTransactionDetail(new Date()))->addReference($detail, $this->getXmlDetail());
    }

    public function testItDoesNotAddAdditionalTransactionInformationIfThereIsNoneInXml(): void
    {
        $detail = $this->createMock(DTO\EntryTransactionDetail::class);

        $detail
            ->expects(self::never())
            ->method('setAdditionalTransactionInformation')
            ->with(self::anything());

        $xmlDetail = new SimpleXMLElement('<content></content>');
        (new Camt053\Decoder\EntryTransactionDetail(new Date()))->addAdditionalTransactionInformation($detail, $xmlDetail);
    }

    public function testItAddsAdditionalTransactionInformationIfItIsPresentInXml(): void
    {
        $detail = $this->createMock(DTO\EntryTransactionDetail::class);

        $detail
            ->expects(self::once())
            ->method('setAdditionalTransactionInformation')
            ->with(self::isInstanceOf(DTO\AdditionalTransactionInformation::class));

        (new Camt053\Decoder\EntryTransactionDetail(new Date()))->addAdditionalTransactionInformation($detail, $this->getXmlDetail());
    }

    public function testItDoesNotAddRemittanceInformationIfThereIsNoneInXml(): void
    {
        $detail = $this->createMock(DTO\EntryTransactionDetail::class);

        $detail
            ->expects(self::never())
            ->method('setRemittanceInformation')
            ->with(self::anything());

        $xmlDetail = new SimpleXMLElement('<content></content>');
        (new Camt053\Decoder\EntryTransactionDetail(new Date()))->addRemittanceInformation($detail, $xmlDetail);
    }

    public function testItAddsRemittanceInformationAndCreditorReferenceIfItIsPresentInXml(): void
    {
        $detail = $this->createMock(DTO\EntryTransactionDetail::class);

        $detail
            ->expects(self::once())
            ->method('setRemittanceInformation')
            ->with(self::isInstanceOf(DTO\RemittanceInformation::class));

        (new Camt053\Decoder\EntryTransactionDetail(new Date()))->addRemittanceInformation($detail, $this->getXmlDetail());
    }

    public function testItAddsRemittanceInformationIfItIsPresentInXml(): void
    {
        $detail = $this->createMock(DTO\EntryTransactionDetail::class);

        $detail
            ->expects(self::once())
            ->method('setRemittanceInformation')
            ->with(self::isInstanceOf(DTO\RemittanceInformation::class));

        $xmlDetail = new SimpleXMLElement('<content><RmtInf><Ustrd>Lorem</Ustrd></RmtInf></content>');

        (new Camt053\Decoder\EntryTransactionDetail(new Date()))->addRemittanceInformation($detail, $xmlDetail);
    }

    public function testItDoesNotAddReturnInformationIfThereIsNoneInXml(): void
    {
        $detail = $this->createMock(DTO\EntryTransactionDetail::class);

        $detail
            ->expects(self::never())
            ->method('setReturnInformation')
            ->with(self::anything());

        $xmlDetail = new SimpleXMLElement('<content></content>');
        (new Camt053\Decoder\EntryTransactionDetail(new Date()))->addReturnInformation($detail, $xmlDetail);
    }

    public function testItAddsReturnInformationIfItIsPresentInXml(): void
    {
        $detail = $this->createMock(DTO\EntryTransactionDetail::class);

        $detail
            ->expects(self::once())
            ->method('setReturnInformation')
            ->with(self::isInstanceOf(DTO\ReturnInformation::class));

        (new Camt053\Decoder\EntryTransactionDetail(new Date()))->addReturnInformation($detail, $this->getXmlDetail());
    }

    public function testItDoesNotAddRelatedPartiesIfThereIsNoneInXml(): void
    {
        $detail = $this->createMock(DTO\EntryTransactionDetail::class);

        $detail
            ->expects(self::never())
            ->method('addRelatedParty')
            ->with(self::anything());

        $xmlDetail = new SimpleXMLElement('<content></content>');
        (new Camt053\Decoder\EntryTransactionDetail(new Date()))->addRelatedParties($detail, $xmlDetail);
    }

    public function testItAddsRelatedPartiesIfIsPresentInXml(): void
    {
        $detail = $this->createMock(DTO\EntryTransactionDetail::class);

        $detail
            ->expects(self::once())
            ->method('addRelatedParty')
            ->with(self::isInstanceOf(DTO\RelatedParty::class));

        (new Camt053\Decoder\EntryTransactionDetail(new Date()))->addRelatedParties($detail, $this->getXmlDetail());
    }

    public function testItDoesNotAddRelatedDatesIfThereIsNoneInXml(): void
    {
        $detail = $this->createMock(DTO\EntryTransactionDetail::class);

        $detail
            ->expects(self::never())
            ->method('setRelatedDates')
            ->with(self::anything());

        $xmlDetail = new SimpleXMLElement('<content></content>');
        (new Camt053\Decoder\EntryTransactionDetail(new Date()))->addRelatedDates($detail, $xmlDetail);
    }

    public function testItAddsRelatedDatesIfIsPresentInXml(): void
    {
        $detail = $this->createMock(DTO\EntryTransactionDetail::class);

        $detail
            ->expects(self::once())
            ->method('setRelatedDates')
            ->with(self::isInstanceOf(DTO\RelatedDates::class));

        (new Camt053\Decoder\EntryTransactionDetail(new Date()))->addRelatedDates($detail, $this->getXmlDetail());
    }

    public function testItDoesNotAddChargesIfThereIsNoneInXml(): void
    {
        $detail = $this->createMock(DTO\EntryTransactionDetail::class);

        $detail
            ->expects(self::never())
            ->method('setCharges')
            ->with(self::anything());

        $xmlDetail = new SimpleXMLElement('<content></content>');
        (new Camt053\Decoder\EntryTransactionDetail(new Date()))->addCharges($detail, $xmlDetail);
    }

    public function testItAddsChargesIfIsPresentInXml(): void
    {
        $detail = $this->createMock(DTO\EntryTransactionDetail::class);

        $detail
            ->expects(self::once())
            ->method('setCharges')
            ->with(self::isInstanceOf(DTO\Charges::class));

        (new Camt053\Decoder\EntryTransactionDetail(new Date()))->addCharges($detail, $this->getXmlDetail());
    }

    #[DataProvider('providerChargesIncludedIndicator')]
    public function testItReadsChargesIncludedIndicator(string $xmlIndicator, bool $expected): void
    {
        $detail = new DTO\EntryTransactionDetail();
        $xmlDetail = new SimpleXMLElement('<content><Chrgs><Rcrd><Amt Ccy="CHF">1.75</Amt><CdtDbtInd>DBIT</CdtDbtInd>' . $xmlIndicator . '</Rcrd></Chrgs></content>');

        (new Camt053\Decoder\EntryTransactionDetail(new Date()))->addCharges($detail, $xmlDetail);

        self::assertSame($expected, $detail->getCharges()?->getRecord()?->getChargesIncludedIndicator());
    }

    public static function providerChargesIncludedIndicator(): iterable
    {
        yield 'true' => ['<ChrgInclInd>true</ChrgInclInd>', true];
        yield '1' => ['<ChrgInclInd>1</ChrgInclInd>', true];
        yield 'true with whitespace' => ['<ChrgInclInd> true </ChrgInclInd>', true];
        yield 'false' => ['<ChrgInclInd>false</ChrgInclInd>', false];
        yield '0' => ['<ChrgInclInd>0</ChrgInclInd>', false];
        yield 'missing' => ['', false];
    }

    public function testItAddsAmountDetailsIfIsPresentInXmsl(): void
    {
        $detail = $this->createMock(DTO\EntryTransactionDetail::class);

        $detail
            ->expects(self::once())
            ->method('setAmountDetails')
            ->with(self::isInstanceOf(Money::class));

        $CdtDbtInd = new SimpleXMLElement('<content>DBIT</content>');
        (new Camt053\Decoder\EntryTransactionDetail(new Date()))->addAmountDetails($detail, $this->getXmlDetail(), $CdtDbtInd);
    }

    public function testItAddsAmountIfIsPresentInXmsl(): void
    {
        $detail = $this->createMock(DTO\EntryTransactionDetail::class);

        $detail
            ->expects(self::once())
            ->method('setAmount')
            ->with(self::isInstanceOf(Money::class));

        $CdtDbtInd = new SimpleXMLElement('<content>DBIT</content>');
        (new Camt053\Decoder\EntryTransactionDetail(new Date()))->addAmount($detail, $this->getXmlDetail(), $CdtDbtInd);
    }

    private function getXmlDetail(): SimpleXMLElement
    {
        $xmlContent = <<<XML
<content>
    <Refs>
        <EndToEndId>some end to end id</EndToEndId>
        <MndtId>some mandate id</MndtId>
    </Refs>
    <AddtlTxInf>additional transaction information</AddtlTxInf>
    <RtrInf>
        <Rsn>
            <Cd>lorem</Cd>
        </Rsn>
        <AddtlInf>ipsum</AddtlInf>
    </RtrInf>
    <RmtInf>
        <Strd>
            <CdtrRefInf>
                <Ref>Some reference</Ref>
            </CdtrRefInf>
            <Cd>lorem</Cd>
        </Strd>
    </RmtInf>
    <RltdDts>
      <AccptncDtTm>2017-02-27T15:23:45.446</AccptncDtTm>
    </RltdDts>
    <Chrgs>
      <TtlChrgsAndTaxAmt Ccy="CHF">1.79</TtlChrgsAndTaxAmt>
      <Rcrd>
        <Amt Ccy="CHF">1.75</Amt>
        <CdtDbtInd>DBIT</CdtDbtInd>
        <ChrgInclInd>false</ChrgInclInd>
        <Tp>
          <Prtry>
            <Id>2</Id>
          </Prtry>
        </Tp>
      </Rcrd>
      <Rcrd>
        <Amt Ccy="CHF">0.04</Amt>
        <CdtDbtInd>DBIT</CdtDbtInd>
        <ChrgInclInd>false</ChrgInclInd>
        <Tp>
          <Prtry>
            <Id>4</Id>
          </Prtry>
        </Tp>
      </Rcrd>
    </Chrgs>    
    <RltdPties>
        <Cdtr>
            <Nm>Lorem</Nm>
            <PstlAdr>
                <Ctry>NL</Ctry>
                <AdrLine>NL</AdrLine>
            </PstlAdr>
        </Cdtr>
        <CdtrAcct>
            <Id>
                <IBAN>NL39ULSS6234823955</IBAN>
            </Id>
        </CdtrAcct>
    </RltdPties>
    <AmtDtls>
      <TxAmt>
        <Amt Ccy="CHF">3.1</Amt>
      </TxAmt>
    </AmtDtls>
    <Amt Ccy="JPY">27</Amt>
</content>
XML;

        return new SimpleXMLElement($xmlContent);
    }
}
