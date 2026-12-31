<?php

declare(strict_types=1);

namespace Genkgo\TestCamt\Unit\Decoder;

use Genkgo\Camt\Camt053;
use Genkgo\Camt\Decoder;
use Genkgo\Camt\Decoder\Record;
use Genkgo\Camt\DTO;
use PHPUnit\Framework;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\Attributes\DataProvider;
use SimpleXMLElement;

class RecordTest extends Framework\TestCase
{
    /**
     * @var Decoder\Entry&Framework\MockObject\MockObject
     */
    private $mockedEntryDecoder;

    private Record $decoder;

    protected function setUp(): void
    {
        $this->mockedEntryDecoder = $this->createMock(Decoder\Entry::class);
        $this->decoder = new Record($this->mockedEntryDecoder, new Decoder\Date());
    }

    #[AllowMockObjectsWithoutExpectations]
    public function testItDoesNotAddBalancesIfThereAreNoneInXml(): void
    {
        $record = $this->createMock(Camt053\DTO\Statement::class);

        $record
            ->expects(self::never())
            ->method('addBalance')
            ->with(self::anything());

        $xmlRecord = new SimpleXMLElement('<content></content>');
        $this->decoder->addBalances($record, $xmlRecord);
    }

    #[AllowMockObjectsWithoutExpectations]
    public function testItAddsBalancesIfThereArePresentInXml(): void
    {
        $record = $this->createMock(Camt053\DTO\Statement::class);

        $record
            ->expects(self::exactly(2))
            ->method('addBalance')
            ->with(self::isInstanceOf(DTO\Balance::class));

        $this->decoder->addBalances($record, $this->getXmlRecord());
    }

    public function testItAddsNoEntriesIfThereAreNoneInXml(): void
    {
        $record = $this->createMock(DTO\Record::class);

        $record
            ->expects(self::never())
            ->method('addEntry')
            ->with(self::anything());

        $this->mockedEntryDecoder
            ->expects(self::never())
            ->method('addTransactionDetails')
            ->with(
                self::anything(),
                self::anything(),
            );

        $xmlRecord = new SimpleXMLElement('<content></content>');

        $this->decoder->addEntries($record, $xmlRecord);
    }

    public function testItAddsEntriesIfThereArePresentInXml(): void
    {
        $record = $this->createMock(DTO\Record::class);

        $record
            ->expects(self::once())
            ->method('addEntry')
            ->with(self::isInstanceOf(DTO\Entry::class));

        $this->mockedEntryDecoder
            ->expects(self::once())
            ->method('addTransactionDetails')
            ->with(
                self::isInstanceOf(DTO\Entry::class),
                self::isInstanceOf(SimpleXMLElement::class),
            );

        $this->decoder->addEntries($record, $this->getXmlRecord());
    }

    #[AllowMockObjectsWithoutExpectations]
    #[DataProvider('providerChargesIncludedIndicator')]
    public function testItReadsChargesIncludedIndicator(string $xmlIndicator, bool $expected): void
    {
        $record = $this->createMock(DTO\Record::class);

        $record
            ->expects(self::once())
            ->method('addEntry')
            ->with(self::callback(
                static fn (DTO\Entry $entry): bool => $entry->getCharges()?->getRecord()?->getChargesIncludedIndicator() === $expected
            ));

        $xmlRecord = new SimpleXMLElement('<content><Ntry><Amt Ccy="CHF">10.00</Amt><Chrgs><Rcrd><Amt Ccy="CHF">1.75</Amt><CdtDbtInd>DBIT</CdtDbtInd>' . $xmlIndicator . '</Rcrd></Chrgs></Ntry></content>');

        $this->decoder->addEntries($record, $xmlRecord);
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

    private function getXmlRecord(): SimpleXMLElement
    {
        $xmlContent = <<<XML
<content>
    <Bal>
        <Amt Ccy="EUR">24.22</Amt>
        <Dt>
            <Dt>2014-12-30</Dt>
        </Dt>
        <CdtDbtInd>DBIT</CdtDbtInd>
        <Tp>
            <CdOrPrtry>
                <Cd>OPBD</Cd>
            </CdOrPrtry>
        </Tp>
    </Bal>
    <Bal>
        <Amt Ccy="EUR">80.22</Amt>
        <Dt>
            <Dt>2014-12-30</Dt>
        </Dt>
        <Tp>
            <CdOrPrtry>
                <Cd>CLAV</Cd>
            </CdOrPrtry>
        </Tp>
        <CdtDbtInd>DBIT</CdtDbtInd>
    </Bal>
    <Ntry>
        <Amt Ccy="EUR">1.42</Amt>
        <BookgDt>
            <Dt>2025-07-23</Dt>
        </BookgDt>
        <ValDt>
            <DtTm>2025-07-23T00:00:00.000000000</DtTm>
        </ValDt>
        <CdtDbtInd>DBIT</CdtDbtInd>
        <RvslInd>true</RvslInd>
        <NtryRef>lorem</NtryRef>
        <AcctSvcrRef>ipsum</AcctSvcrRef>
        <NtryDtls>
            <Btch>
                <PmtInfId>id</PmtInfId>
            </Btch>
        </NtryDtls>
    </Ntry>
</content>
XML;

        return new SimpleXMLElement($xmlContent);
    }
}
