<?php
/**
 * AI Client provider adapters for the providers Aimogen holds API keys for.
 *
 * WordPress 7.0 AI features route through the bundled php-ai-client, which only knows
 * providers that have a registered adapter. All of these providers offer OpenAI-compatible
 * APIs (Google through its /v1beta/openai endpoint, Anthropic through its OpenAI SDK
 * compatibility layer), so the AI Client's OpenAI-compatible base classes cover them.
 *
 * Loaded only when "Let WordPress AI use Aimogen's API keys" is on, only when the AI Client
 * exists, and never over an adapter another plugin already registered (for example the
 * official "AI Provider for OpenAI" plugin).
 *
 * Free version of Aimogen Pro's adapters, with its own class names so both can be installed.
 */

use WordPress\AiClient\AiClient;
use WordPress\AiClient\Common\Exception\RuntimeException;
use WordPress\AiClient\Messages\Enums\ModalityEnum;
use WordPress\AiClient\Providers\ApiBasedImplementation\AbstractApiProvider;
use WordPress\AiClient\Providers\Contracts\ModelMetadataDirectoryInterface;
use WordPress\AiClient\Providers\Contracts\ProviderAvailabilityInterface;
use WordPress\AiClient\Providers\DTO\ProviderMetadata;
use WordPress\AiClient\Providers\Enums\ProviderTypeEnum;
use WordPress\AiClient\Providers\Http\DTO\ApiKeyRequestAuthentication;
use WordPress\AiClient\Providers\Http\DTO\Request;
use WordPress\AiClient\Providers\Http\DTO\Response;
use WordPress\AiClient\Providers\Http\Enums\HttpMethodEnum;
use WordPress\AiClient\Providers\Http\Enums\RequestAuthenticationMethod;
use WordPress\AiClient\Providers\Http\Exception\ResponseException;
use WordPress\AiClient\Providers\Models\Contracts\ModelInterface;
use WordPress\AiClient\Providers\Models\DTO\ModelMetadata;
use WordPress\AiClient\Providers\Models\DTO\SupportedOption;
use WordPress\AiClient\Providers\Models\Enums\CapabilityEnum;
use WordPress\AiClient\Providers\Models\Enums\OptionEnum;
use WordPress\AiClient\Providers\OpenAiCompatibleImplementation\AbstractOpenAiCompatibleImageGenerationModel;
use WordPress\AiClient\Providers\OpenAiCompatibleImplementation\AbstractOpenAiCompatibleModelMetadataDirectory;
use WordPress\AiClient\Providers\OpenAiCompatibleImplementation\AbstractOpenAiCompatibleTextGenerationModel;

if (!defined('ABSPATH')) {
    exit;
}

/** Registrar and shared configuration. */
final class Aimogen_Lite_WPAI_Providers
{
    /**
     * 'listing' => 'http' for providers with an OpenAI-compatible GET /models endpoint (with the
     * plugin's model lists as fallback), 'static' for providers whose models come from the lists.
     */
    public static function config()
    {
        return (array) apply_filters('aimogen_lite_wpai_provider_adapters', array(
            'openai'      => array('name' => 'OpenAI', 'base_url' => rtrim(aimogen_get_openai_api_base_url(), '/') . '/v1', 'credentials_url' => 'https://platform.openai.com/api-keys', 'type' => 'cloud', 'listing' => 'http', 'class' => 'Aimogen_Lite_WPAI_Provider_OpenAI'),
            'anthropic'   => array('name' => 'Anthropic', 'base_url' => 'https://api.anthropic.com/v1', 'credentials_url' => 'https://console.anthropic.com/settings/keys', 'type' => 'cloud', 'listing' => 'static', 'class' => 'Aimogen_Lite_WPAI_Provider_Anthropic'),
            'google'      => array('name' => 'Google', 'base_url' => 'https://generativelanguage.googleapis.com/v1beta/openai', 'credentials_url' => 'https://aistudio.google.com/api-keys', 'type' => 'cloud', 'listing' => 'http', 'strip_prefix' => 'models/', 'class' => 'Aimogen_Lite_WPAI_Provider_Google'),
            'openrouter'  => array('name' => 'OpenRouter', 'base_url' => 'https://openrouter.ai/api/v1', 'credentials_url' => 'https://openrouter.ai/keys', 'type' => 'cloud', 'listing' => 'http', 'class' => 'Aimogen_Lite_WPAI_Provider_OpenRouter'),
            'perplexity'  => array('name' => 'Perplexity', 'base_url' => 'https://api.perplexity.ai', 'credentials_url' => 'https://www.perplexity.ai/settings/api', 'type' => 'cloud', 'listing' => 'static', 'class' => 'Aimogen_Lite_WPAI_Provider_Perplexity'),
            'groq'        => array('name' => 'Groq', 'base_url' => 'https://api.groq.com/openai/v1', 'credentials_url' => 'https://console.groq.com/keys', 'type' => 'cloud', 'listing' => 'http', 'class' => 'Aimogen_Lite_WPAI_Provider_Groq'),
            'nvidia'      => array('name' => 'NVIDIA', 'base_url' => 'https://integrate.api.nvidia.com/v1', 'credentials_url' => 'https://build.nvidia.com/', 'type' => 'cloud', 'listing' => 'http', 'class' => 'Aimogen_Lite_WPAI_Provider_NVIDIA'),
            'xai'         => array('name' => 'xAI', 'base_url' => 'https://api.x.ai/v1', 'credentials_url' => 'https://console.x.ai/', 'type' => 'cloud', 'listing' => 'http', 'class' => 'Aimogen_Lite_WPAI_Provider_XAI'),
            'huggingface' => array('name' => 'Hugging Face', 'base_url' => 'https://router.huggingface.co/v1', 'credentials_url' => 'https://huggingface.co/settings/tokens', 'type' => 'cloud', 'listing' => 'http', 'class' => 'Aimogen_Lite_WPAI_Provider_HuggingFace'),
            'ollama'      => array('name' => 'Ollama', 'base_url' => '', 'credentials_url' => null, 'type' => 'server', 'listing' => 'http', 'class' => 'Aimogen_Lite_WPAI_Provider_Ollama'),
        ));
    }

    /** Register every adapter that is missing and give it the key stored in Aimogen. */
    public static function register()
    {
        if (!class_exists(AiClient::class)) {
            return;
        }
        try {
            $registry = AiClient::defaultRegistry();
        } catch (\Throwable $e) {
            return;
        }
        foreach (self::config() as $provider_id => $config) {
            try {
                if ($registry->hasProvider($provider_id) || $registry->hasProvider($config['class'])) {
                    continue;
                }
                $registry->registerProvider($config['class']);
                $key = $provider_id === 'ollama' ? 'ollama' : Aimogen_Lite_WP_AI::credential($provider_id);
                if ($key !== '') {
                    $registry->setProviderRequestAuthentication($provider_id, new ApiKeyRequestAuthentication($key));
                }
            } catch (\Throwable $e) {
                aimogen_log_to_file('WordPress AI: failed to register the AI Client adapter for ' . $provider_id . ': ' . $e->getMessage());
            }
        }
    }

    public static function url($provider_id, $path = '')
    {
        $base = self::base_url($provider_id);
        return $path === '' ? $base : $base . '/' . ltrim($path, '/');
    }

    public static function base_url($provider_id)
    {
        if ($provider_id === 'ollama') {
            $url = rtrim(Aimogen_Lite_WP_AI::credential('ollama'), '/');
            if ($url === '') {
                $url = 'http://localhost:11434';
            }
            return substr($url, -3) === '/v1' ? $url : $url . '/v1';
        }
        $config = self::config();
        return isset($config[$provider_id]['base_url']) ? rtrim((string) $config[$provider_id]['base_url'], '/') : '';
    }

    /** Model metadata from the plugin's own model lists. */
    public static function curated_model_metadata($provider_id)
    {
        $lists = Aimogen_Lite_WP_AI::models_for($provider_id);
        $map = array();
        foreach ($lists['text'] as $model_id) {
            $map[$model_id] = self::text_model_metadata($model_id);
        }
        foreach ($lists['image'] as $model_id) {
            if (!isset($map[$model_id])) {
                $map[$model_id] = self::image_model_metadata($model_id);
            }
        }
        return $map;
    }

    public static function text_model_metadata($model_id, $display_name = '')
    {
        $options = array(
            new SupportedOption(OptionEnum::systemInstruction()),
            new SupportedOption(OptionEnum::candidateCount()),
            new SupportedOption(OptionEnum::maxTokens()),
        );
        if (!self::rejects_sampling_params($model_id)) {
            $options[] = new SupportedOption(OptionEnum::temperature());
            $options[] = new SupportedOption(OptionEnum::topP());
        }
        $options = array_merge($options, array(
            new SupportedOption(OptionEnum::stopSequences()),
            new SupportedOption(OptionEnum::outputMimeType(), array('text/plain', 'application/json')),
            new SupportedOption(OptionEnum::outputSchema()),
            new SupportedOption(OptionEnum::customOptions()),
            new SupportedOption(OptionEnum::inputModalities(), array(array(ModalityEnum::text()))),
            new SupportedOption(OptionEnum::outputModalities(), array(array(ModalityEnum::text()))),
        ));
        return new ModelMetadata($model_id, $display_name !== '' ? $display_name : $model_id, array(CapabilityEnum::textGeneration(), CapabilityEnum::chatHistory()), $options);
    }

    public static function image_model_metadata($model_id, $display_name = '')
    {
        return new ModelMetadata($model_id, $display_name !== '' ? $display_name : $model_id, array(CapabilityEnum::imageGeneration()), array(
            new SupportedOption(OptionEnum::candidateCount()),
            new SupportedOption(OptionEnum::outputMimeType(), array('image/png')),
            new SupportedOption(OptionEnum::customOptions()),
            new SupportedOption(OptionEnum::inputModalities(), array(array(ModalityEnum::text()))),
            new SupportedOption(OptionEnum::outputModalities(), array(array(ModalityEnum::image()))),
        ));
    }

    public static function is_image_model_id($model_id)
    {
        return (bool) preg_match('/(dall-e|gpt-image|imagen|grok-[0-9.]+-image|flux|stable-diffusion|sdxl)/i', $model_id);
    }

    public static function is_unsupported_model_id($model_id)
    {
        return (bool) preg_match('/(embed|whisper|transcribe|moderation|guard|rerank|^tts-|-tts$|-tts-|audio|realtime|sora|veo-|omni-[0-9.]+-flash|imagine-video|babbage|davinci|-instruct|aqa)/i', $model_id);
    }

    /** Newer Claude models reject temperature and top_p with HTTP 400, even at default values. */
    public static function rejects_sampling_params($model_id)
    {
        if (strpos($model_id, '/') !== false) {
            $model_id = substr($model_id, strrpos($model_id, '/') + 1);
        }
        $prefixes = (array) apply_filters('aimogen_lite_wpai_no_sampling_model_prefixes', array(
            'claude-opus-4-6', 'claude-opus-4-7', 'claude-opus-4-8', 'claude-opus-5', 'claude-opus-5-5', 'claude-opus-5-6',
            'claude-sonnet-5', 'claude-sonnet-5-5', 'claude-sonnet-5-6', 'claude-haiku-5-5', 'claude-sonnet-4-6',
            'claude-fable-5', 'claude-fable-5-1', 'claude-fable-5-2', 'claude-mythos-5', 'claude-mythos-5-1', 'claude-mythos-5-2',
        ), $model_id);
        foreach ($prefixes as $prefix) {
            if (is_string($prefix) && $prefix !== '' && ($model_id === $prefix || strpos($model_id, $prefix . '-') === 0)) {
                return true;
            }
        }
        return false;
    }

    public static function strip_rejected_sampling_params(array $params, $model_id)
    {
        if (self::rejects_sampling_params($model_id)) {
            foreach (array('temperature', 'top_p', 'presence_penalty', 'frequency_penalty', 'logprobs', 'top_logprobs') as $key) {
                unset($params[$key]);
            }
        }
        return $params;
    }
}

class Aimogen_Lite_WPAI_Text_Model extends AbstractOpenAiCompatibleTextGenerationModel
{
    protected function createRequest(HttpMethodEnum $method, string $path, array $headers = array(), $data = null): Request
    {
        return new Request($method, Aimogen_Lite_WPAI_Providers::url($this->providerMetadata()->getId(), $path), $headers, $data);
    }

    protected function prepareGenerateTextParams(array $prompt): array
    {
        return Aimogen_Lite_WPAI_Providers::strip_rejected_sampling_params(parent::prepareGenerateTextParams($prompt), $this->metadata()->getId());
    }
}

class Aimogen_Lite_WPAI_Image_Model extends AbstractOpenAiCompatibleImageGenerationModel
{
    protected function createRequest(HttpMethodEnum $method, string $path, array $headers = array(), $data = null): Request
    {
        return new Request($method, Aimogen_Lite_WPAI_Providers::url($this->providerMetadata()->getId(), $path), $headers, $data);
    }
}

/** GET /models where available, falling back to the plugin's model lists. */
class Aimogen_Lite_WPAI_Model_Directory extends AbstractOpenAiCompatibleModelMetadataDirectory
{
    private $provider_id;

    public function __construct(string $provider_id)
    {
        $this->provider_id = $provider_id;
    }

    /** The parent keys its cache by class name; every provider shares this class. */
    protected function getBaseCacheKey(): string
    {
        return 'ai_client_' . AiClient::VERSION . '_' . md5(static::class . '_' . $this->provider_id);
    }

    protected function sendListModelsRequest(): array
    {
        // Without a key the provider must not report models, or it would show as connected.
        if (Aimogen_Lite_WP_AI::credential($this->provider_id) === '') {
            throw new RuntimeException(sprintf('No %s credential is configured in Aimogen.', $this->provider_id));
        }
        $config = Aimogen_Lite_WPAI_Providers::config();
        if (($config[$this->provider_id]['listing'] ?? 'http') !== 'http') {
            return Aimogen_Lite_WPAI_Providers::curated_model_metadata($this->provider_id);
        }
        try {
            return parent::sendListModelsRequest();
        } catch (\Throwable $e) {
            $fallback = Aimogen_Lite_WPAI_Providers::curated_model_metadata($this->provider_id);
            if (!empty($fallback)) {
                return $fallback;
            }
            throw $e;
        }
    }

    protected function createRequest(HttpMethodEnum $method, string $path, array $headers = array(), $data = null): Request
    {
        return new Request($method, Aimogen_Lite_WPAI_Providers::url($this->provider_id, $path), $headers, $data);
    }

    protected function parseResponseToModelMetadataList(Response $response): array
    {
        $data = $response->getData();
        if (!isset($data['data']) || !is_array($data['data']) || empty($data['data'])) {
            throw ResponseException::fromMissingData($this->provider_id, 'data');
        }
        $config = Aimogen_Lite_WPAI_Providers::config();
        $strip = $config[$this->provider_id]['strip_prefix'] ?? '';
        $models = array();
        foreach ($data['data'] as $model_data) {
            if (!is_array($model_data) || empty($model_data['id']) || !is_string($model_data['id'])) {
                continue;
            }
            $model_id = $model_data['id'];
            if ($strip !== '' && strpos($model_id, $strip) === 0) {
                $model_id = substr($model_id, strlen($strip));
            }
            $name = isset($model_data['name']) && is_string($model_data['name']) ? $model_data['name'] : $model_id;
            if (Aimogen_Lite_WPAI_Providers::is_image_model_id($model_id)) {
                $models[] = Aimogen_Lite_WPAI_Providers::image_model_metadata($model_id, $name);
            } elseif (!Aimogen_Lite_WPAI_Providers::is_unsupported_model_id($model_id)) {
                $models[] = Aimogen_Lite_WPAI_Providers::text_model_metadata($model_id, $name);
            }
        }
        return $models;
    }
}

/** A provider is configured only while Aimogen holds a key for it (cached catalogs do not count). */
class Aimogen_Lite_WPAI_Provider_Availability implements ProviderAvailabilityInterface
{
    private $provider_id;
    private $directory;

    public function __construct(string $provider_id, ModelMetadataDirectoryInterface $directory)
    {
        $this->provider_id = $provider_id;
        $this->directory = $directory;
    }

    public function isConfigured(): bool
    {
        if (Aimogen_Lite_WP_AI::credential($this->provider_id) === '') {
            return false;
        }
        try {
            $this->directory->listModelMetadata();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}

abstract class Aimogen_Lite_WPAI_Abstract_Provider extends AbstractApiProvider
{
    abstract protected static function id(): string;

    protected static function baseUrl(): string
    {
        return Aimogen_Lite_WPAI_Providers::base_url(static::id());
    }

    protected static function createModel(ModelMetadata $modelMetadata, ProviderMetadata $providerMetadata): ModelInterface
    {
        foreach ($modelMetadata->getSupportedCapabilities() as $capability) {
            if ($capability->isImageGeneration()) {
                return new Aimogen_Lite_WPAI_Image_Model($modelMetadata, $providerMetadata);
            }
        }
        return new Aimogen_Lite_WPAI_Text_Model($modelMetadata, $providerMetadata);
    }

    protected static function createProviderMetadata(): ProviderMetadata
    {
        $config = Aimogen_Lite_WPAI_Providers::config();
        $entry = $config[static::id()];
        $args = array(
            static::id(),
            (string) $entry['name'],
            $entry['type'] === 'server' ? ProviderTypeEnum::server() : ProviderTypeEnum::cloud(),
            isset($entry['credentials_url']) ? $entry['credentials_url'] : null,
            RequestAuthenticationMethod::apiKey(),
        );
        // The description argument exists since AI Client 1.2.0.
        if (version_compare(AiClient::VERSION, '1.2.0', '>=')) {
            $args[] = sprintf('%s, using the API key stored in Aimogen.', (string) $entry['name']);
        }
        return new ProviderMetadata(...$args);
    }

    protected static function createProviderAvailability(): ProviderAvailabilityInterface
    {
        return new Aimogen_Lite_WPAI_Provider_Availability(static::id(), static::modelMetadataDirectory());
    }

    protected static function createModelMetadataDirectory(): ModelMetadataDirectoryInterface
    {
        return new Aimogen_Lite_WPAI_Model_Directory(static::id());
    }
}

// One class per provider: the registry and the provider static caches are keyed by class name.
class Aimogen_Lite_WPAI_Provider_OpenAI extends Aimogen_Lite_WPAI_Abstract_Provider { protected static function id(): string { return 'openai'; } }
class Aimogen_Lite_WPAI_Provider_Anthropic extends Aimogen_Lite_WPAI_Abstract_Provider { protected static function id(): string { return 'anthropic'; } }
class Aimogen_Lite_WPAI_Provider_Google extends Aimogen_Lite_WPAI_Abstract_Provider { protected static function id(): string { return 'google'; } }
class Aimogen_Lite_WPAI_Provider_OpenRouter extends Aimogen_Lite_WPAI_Abstract_Provider { protected static function id(): string { return 'openrouter'; } }
class Aimogen_Lite_WPAI_Provider_Perplexity extends Aimogen_Lite_WPAI_Abstract_Provider { protected static function id(): string { return 'perplexity'; } }
class Aimogen_Lite_WPAI_Provider_Groq extends Aimogen_Lite_WPAI_Abstract_Provider { protected static function id(): string { return 'groq'; } }
class Aimogen_Lite_WPAI_Provider_NVIDIA extends Aimogen_Lite_WPAI_Abstract_Provider { protected static function id(): string { return 'nvidia'; } }
class Aimogen_Lite_WPAI_Provider_XAI extends Aimogen_Lite_WPAI_Abstract_Provider { protected static function id(): string { return 'xai'; } }
class Aimogen_Lite_WPAI_Provider_HuggingFace extends Aimogen_Lite_WPAI_Abstract_Provider { protected static function id(): string { return 'huggingface'; } }
class Aimogen_Lite_WPAI_Provider_Ollama extends Aimogen_Lite_WPAI_Abstract_Provider { protected static function id(): string { return 'ollama'; } }
