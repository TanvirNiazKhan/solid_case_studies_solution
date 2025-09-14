<!-- Background: A document processing tool converts documents between various formats (e.g., PDF, Word, HTML). As user demands increase, the tool needs to support additional formats, such as XML, JSON, or even audio formats. These new conversions must be added without modifying the existing code that handles current formats.

Question: How would you design the document conversion tool to allow new format conversions to be added without altering the existing conversion logic? -->


interface DocumentConverter {
    convert(content: string): string;
}

class PdfConverter implements DocumentConverter {
    convert(content: string): string {
        return `Converted to PDF: ${content}`;
    }
}

class WordConverter implements DocumentConverter {
    convert(content: string): string {
        return `Converted to Word: ${content}`;
    }
}

class HtmlConverter implements DocumentConverter {
    convert(content: string): string {
        return `Converted to HTML: ${content}`;
    }
}
